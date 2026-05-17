<?php
/**
 * Authentication Service
 * Handles login, logout, session management, and RBAC
 */

class AuthService {
    private $userModel;
    private $encryptionService;
    private $sessionTimeout = 1800; // 30 minutes
    
    public function __construct() {
        $this->userModel = new User();
        $this->encryptionService = new EncryptionService();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check session timeout
        $this->checkSessionTimeout();
    }
    
    /**
     * Login user
     */
    public function login($username, $password, $rememberMe = false) {
        try {
            // Validate inputs
            if (empty($username) || empty($password)) {
                return [
                    'success' => false,
                    'message' => 'Username and password are required'
                ];
            }
            
            // Check if account is locked
            if ($this->userModel->isAccountLocked($username)) {
                return [
                    'success' => false,
                    'message' => 'Account is locked. Please try again in 15 minutes.'
                ];
            }
            
            // Find user
            $user = $this->userModel->findByUsername($username);
            
            if (!$user) {
                // Record failed attempt for non-existent user
                return [
                    'success' => false,
                    'message' => 'Invalid username or password'
                ];
            }
            
            // Verify password
            if (!$this->encryptionService->verifyPassword($password, $user['password_hash'])) {
                // Record failed login attempt
                $this->userModel->recordFailedLogin($user['user_id']);
                
                $attemptsLeft = 5 - ($user['login_attempts'] + 1);
                $message = 'Invalid username or password';
                
                if ($attemptsLeft > 0) {
                    $message .= ". $attemptsLeft attempts remaining.";
                } else {
                    $message = 'Account locked due to too many failed attempts.';
                }
                
                return [
                    'success' => false,
                    'message' => $message
                ];
            }
            
            // Check if user is active
            if ($user['status'] !== 'ACTIVE') {
                return [
                    'success' => false,
                    'message' => 'Account is inactive. Contact administrator.'
                ];
            }
            
            // Get user permissions
            $permissions = $this->userModel->getPermissions($user['user_id']);
            
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['permissions'] = $permissions;
            $_SESSION['last_activity'] = time();
            session_regenerate_id(true);
            
            // Generate CSRF token
            $_SESSION['csrf_token'] = $this->encryptionService->generateToken();
            
            // Update last login
            $this->userModel->updateLastLogin($user['user_id']);
            
            // Handle remember me
            if ($rememberMe) {
                $this->setRememberMeCookie($user['user_id']);
            }
            
            // Log the login
            $this->logActivity($user['user_id'], 'LOGIN', 'User logged in successfully', null, null);
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'user_id' => $user['user_id'],
                    'username' => $user['username'],
                    'role_id' => $user['role_id']
                ]
            ];
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during login'
            ];
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        try {
            // Log the logout
            if (isset($_SESSION['user_id'])) {
                $this->logActivity($_SESSION['user_id'], 'LOGOUT', 'User logged out', null, null);
            }
            
            // Clear session
            $_SESSION = [];
            
            // Destroy session cookie
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            // Destroy session
            session_destroy();
            
            // Remove remember me cookie
            if (isset($_COOKIE['remember_token'])) {
                $params = session_get_cookie_params();
                setcookie('remember_token', '', time() - 3600,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            
            return [
                'success' => true,
                'message' => 'Logged out successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during logout'
            ];
        }
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Get current user ID
     */
    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user's role
     */
    public function getCurrentUserRole() {
        return $_SESSION['role_id'] ?? null;
    }
    
    /**
     * Check if user has permission
     */
    public function hasPermission($permissionName) {
        if (!isset($_SESSION['permissions'])) {
            return false;
        }
        
        return array_key_exists($permissionName, $_SESSION['permissions']);
    }
    
    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission($permissionNames) {
        foreach ($permissionNames as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Check if user has all given permissions
     */
    public function hasAllPermissions($permissionNames) {
        foreach ($permissionNames as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }
    
    /**
     * Require authentication (redirect if not logged in)
     */
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            // Store intended URL for redirect after login
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            
            header('Location: /login');
            exit();
        }
    }
    
    /**
     * Require specific permission
     */
    public function requirePermission($permissionName) {
        $this->requireAuth();
        
        if (!$this->hasPermission($permissionName)) {
            header('HTTP/1.1 403 Forbidden');
            die('Access Denied: You do not have permission to access this resource.');
        }
    }
    
    /**
     * Verify CSRF token
     */
    public function verifyCSRFToken($token) {
        return $this->encryptionService->verifyCSRFToken($token);
    }
    
    /**
     * Get CSRF token for forms
     */
    public function getCSRFToken() {
        return $this->encryptionService->generateCSRFToken();
    }
    
    /**
     * Check session timeout
     */
    private function checkSessionTimeout() {
        if (isset($_SESSION['last_activity'])) {
            $inactiveTime = time() - $_SESSION['last_activity'];
            
            if ($inactiveTime > $this->sessionTimeout) {
                $this->logout();
            } else {
                // Update last activity
                $_SESSION['last_activity'] = time();
                session_regenerate_id(true);
            }
        }
    }
    
    /**
     * Set remember me cookie
     */
    private function setRememberMeCookie($userId) {
        $token = $this->encryptionService->generateToken();
        $expiry = time() + (30 * 24 * 60 * 60); // 30 days
        
        // Store token in database
        $db = Database::getInstance();
        $sql = "INSERT INTO remember_tokens (user_id, token, expires_at) 
                VALUES (?, ?, ?)";
        $db->insert($sql, [$userId, hash('sha256', $token), date('Y-m-d H:i:s', $expiry)]);
        
        // Set cookie
        setcookie('remember_token', $token, $expiry, '/', '', true, true);
    }
    
    /**
     * Login with remember me token
     */
    public function loginWithRememberToken() {
        if (!isset($_COOKIE['remember_token'])) {
            return false;
        }
        
        $tokenHash = hash('sha256', $_COOKIE['remember_token']);
        
        $db = Database::getInstance();
        $sql = "SELECT user_id FROM remember_tokens 
                WHERE token = ? AND expires_at > NOW()";
        $result = $db->fetch($sql, [$tokenHash]);
        
        if ($result) {
            // Get user and log them in
            $user = $this->userModel->getById($result['user_id']);
            
            if ($user && $user['status'] === 'ACTIVE') {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['permissions'] = $this->userModel->getPermissions($user['user_id']);
                $_SESSION['last_activity'] = time();
                
                return true;
            }
        }
        
        // Invalid or expired token
        setcookie('remember_token', '', time() - 3600, '/');
        return false;
    }
    
    /**
     * Log user activity
     */
    private function logActivity($userId, $action, $details = '', $tableName = null, $recordId = null) {
        try {
            $db = Database::getInstance();
            $sql = "INSERT INTO audit_logs (user_id, action, details, table_name, record_id, ip_address, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $db->insert($sql, [
                $userId,
                $action,
                $details,
                $tableName,
                $recordId,
                $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ]);
        } catch (Exception $e) {
            error_log("Failed to log activity: " . $e->getMessage());
        }
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Get current user
            $user = $this->userModel->getById($userId);
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found'
                ];
            }
            
            // Verify current password
            if (!$this->encryptionService->verifyPassword($currentPassword, $user['password_hash'])) {
                return [
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ];
            }
            
            // Validate new password
            if (strlen($newPassword) < 8) {
                return [
                    'success' => false,
                    'message' => 'New password must be at least 8 characters'
                ];
            }
            
            // Hash new password
            $newHash = $this->encryptionService->hashPassword($newPassword);
            
            // Update password
            $this->userModel->update($userId, ['password_hash' => $newHash]);
            
            // Log activity
            $this->logActivity($userId, 'PASSWORD_CHANGE', 'Password changed successfully', 'users', $userId);
            
            return [
                'success' => true,
                'message' => 'Password changed successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while changing password'
            ];
        }
    }
}