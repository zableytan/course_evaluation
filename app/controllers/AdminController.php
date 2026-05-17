<?php
/**
 * Admin Controller
 * User management, audit logs, and system administration
 */

class AdminController {
    private $authService;
    private $userModel;
    private $auditService;
    
    public function __construct() {
        $this->authService = new AuthService();
        $this->userModel = new User();
        $this->auditService = new AuditService();
    }
    
    /**
     * List all users
     */
    public function users() {
        $this->authService->requirePermission('MANAGE_USERS');
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 20;
        
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        
        // Get users with roles
        $users = $db->fetchAll(
            "SELECT u.*, r.role_name 
             FROM users u 
             LEFT JOIN roles r ON u.role_id = r.role_id 
             WHERE u.deleted_at IS NULL 
             ORDER BY u.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
        
        $totalUsers = $db->fetch(
            "SELECT COUNT(*) as total FROM users WHERE deleted_at IS NULL"
        );
        
        $totalPages = ceil(($totalUsers['total'] ?? 0) / $limit);
        
        // Get all roles
        $roles = $db->fetchAll("SELECT * FROM roles ORDER BY permission_level DESC");
        
        $pageTitle = 'User Management';
        $currentPage = 'admin';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/admin/users.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create user form
     */
    public function createUser() {
        $this->authService->requirePermission('MANAGE_USERS');
        
        $db = Database::getInstance();
        $roles = $db->fetchAll("SELECT * FROM roles ORDER BY permission_level DESC");
        
        $pageTitle = 'Create User';
        $currentPage = 'admin';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/admin/create_user.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store new user
     */
    public function storeUser() {
        $this->authService->requirePermission('MANAGE_USERS');
        
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        // Validate inputs
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId = intval($_POST['role_id'] ?? 0);
        
        if (empty($username) || empty($email) || empty($password) || empty($roleId)) {
            $this->sendJsonResponse(false, 'All fields are required');
            return;
        }
        
        // Check if username exists
        $db = Database::getInstance();
        $existing = $db->fetch("SELECT user_id FROM users WHERE username = ?", [$username]);
        
        if ($existing) {
            $this->sendJsonResponse(false, 'Username already exists');
            return;
        }
        
        // Check if email exists
        $existingEmail = $db->fetch("SELECT user_id FROM users WHERE email = ?", [$email]);
        
        if ($existingEmail) {
            $this->sendJsonResponse(false, 'Email already exists');
            return;
        }
        
        // Create user
        $encryption = new EncryptionService();
        $passwordHash = $encryption->hashPassword($password);
        
        $userId = $db->insert(
            "INSERT INTO users (username, email, password_hash, first_name, last_name, role_id, status) 
             VALUES (?, ?, ?, ?, ?, ?, 'ACTIVE')",
            [
                $username,
                $email,
                $passwordHash,
                $_POST['first_name'] ?? '',
                $_POST['last_name'] ?? '',
                $roleId
            ]
        );
        
        // Log the action
        $this->auditService->logCreate(
            $this->authService->getCurrentUserId(),
            'users',
            $userId,
            ['username' => $username, 'email' => $email]
        );
        
        $this->sendJsonResponse(true, 'User created successfully', ['user_id' => $userId]);
    }
    
    /**
     * Edit user form
     */
    public function editUser($id) {
        $this->authService->requirePermission('MANAGE_USERS');
        
        $db = Database::getInstance();
        $user = $db->fetch(
            "SELECT u.*, r.role_name FROM users u 
             LEFT JOIN roles r ON u.role_id = r.role_id 
             WHERE u.user_id = ? AND u.deleted_at IS NULL",
            [$id]
        );
        
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            header('Location: /admin/users');
            exit();
        }
        
        $roles = $db->fetchAll("SELECT * FROM roles ORDER BY permission_level DESC");
        
        $pageTitle = 'Edit User';
        $currentPage = 'admin';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/admin/edit_user.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Update user
     */
    public function updateUser($id) {
        $this->authService->requirePermission('MANAGE_USERS');
        
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        $db = Database::getInstance();
        
        $updateData = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'role_id' => intval($_POST['role_id'] ?? 0),
            'status' => $_POST['status'] ?? 'ACTIVE',
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Update password if provided
        if (!empty($_POST['password'])) {
            $encryption = new EncryptionService();
            $updateData['password_hash'] = $encryption->hashPassword($_POST['password']);
        }
        
        $sets = [];
        $params = [];
        foreach ($updateData as $key => $value) {
            $sets[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $sets) . " WHERE user_id = ?";
        $db->update($sql, $params);
        
        // Log the action
        $this->auditService->logUpdate(
            $this->authService->getCurrentUserId(),
            'users',
            $id,
            null,
            $updateData
        );
        
        $this->sendJsonResponse(true, 'User updated successfully');
    }
    
    /**
     * Delete user (soft delete)
     */
    public function deleteUser($id) {
        $this->authService->requirePermission('MANAGE_USERS');
        
        // Prevent deleting own account
        if ($id == $this->authService->getCurrentUserId()) {
            $this->sendJsonResponse(false, 'Cannot delete your own account');
            return;
        }
        
        $db = Database::getInstance();
        $db->update(
            "UPDATE users SET deleted_at = NOW(), status = 'INACTIVE' WHERE user_id = ?",
            [$id]
        );
        
        // Log the action
        $this->auditService->logDelete(
            $this->authService->getCurrentUserId(),
            'users',
            $id,
            null
        );
        
        $this->sendJsonResponse(true, 'User deleted successfully');
    }
    
    /**
     * Toggle user status
     */
    public function toggleStatus($id) {
        $this->authService->requirePermission('MANAGE_USERS');
        
        $db = Database::getInstance();
        $user = $db->fetch("SELECT status FROM users WHERE user_id = ?", [$id]);
        
        $newStatus = ($user['status'] === 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
        
        $db->update(
            "UPDATE users SET status = ?, updated_at = NOW() WHERE user_id = ?",
            [$newStatus, $id]
        );
        
        $this->sendJsonResponse(true, "User status changed to $newStatus");
    }
    
    /**
     * View audit logs
     */
    public function auditLogs() {
        $this->authService->requirePermission('VIEW_AUDIT_LOGS');
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 50;
        
        $filters = [
            'user_id' => $_GET['user_id'] ?? '',
            'action' => $_GET['action'] ?? '',
            'table_name' => $_GET['table'] ?? '',
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t')
        ];
        
        $logs = $this->auditService->getFilteredLogs($filters, $page, $limit);
        
        $pageTitle = 'Audit Logs';
        $currentPage = 'admin';
        
        ob_start();
        require_once 'views/admin/audit_logs.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    private function sendJsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit();
    }
}