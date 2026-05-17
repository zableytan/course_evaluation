<?php
/**
 * Authentication Controller
 * Handles login, logout, and user session management
 */

class AuthController {
    private $authService;
    private $validationService;
    
    public function __construct() {
        $this->authService = new AuthService();
        $this->validationService = new ValidationService();
    }
    
    /**
     * Show login form
     */
    public function showLoginForm() {
        // If already logged in, redirect to dashboard
        if ($this->authService->isLoggedIn()) {
            header('Location: /dashboard');
            exit();
        }
        
        // Check remember me token
        if ($this->authService->loginWithRememberToken()) {
            header('Location: /dashboard');
            exit();
        }
        
        // Include login view
        $csrfToken = $this->authService->getCSRFToken();
        require_once __DIR__ . '/../../views/auth/login.php';
    }
    
    /**
     * Process login
     */
    public function login() {
        // Verify CSRF token
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        // Validate inputs
        $username = $this->validationService->sanitizeString($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $rememberMe = isset($_POST['remember_me']);
        
        if (empty($username) || empty($password)) {
            $this->sendJsonResponse(false, 'Username and password are required');
            return;
        }
        
        // Attempt login
        $result = $this->authService->login($username, $password, $rememberMe);
        
        if ($result['success']) {
            // Redirect to intended URL or dashboard
            $intendedUrl = $_SESSION['intended_url'] ?? '/dashboard';
            unset($_SESSION['intended_url']);
            header('Location: ' . $intendedUrl);
            exit();
        } else {
            // Set error message and redirect back to login
            $_SESSION['error_message'] = $result['message'];
            header('Location: /login');
            exit();
        }
    }
    
    /**
     * Process logout
     */
    public function logout() {
        $result = $this->authService->logout();
        header('Location: /login?message=' . urlencode($result['message']));
        exit();
    }
    
    /**
     * Show change password form
     */
    public function showChangePasswordForm() {
        $this->authService->requireAuth();
        
        $csrfToken = $this->authService->getCSRFToken();
        require_once __DIR__ . '/../../views/auth/change_password.php';
    }
    
    /**
     * Process password change
     */
    public function changePassword() {
        $this->authService->requireAuth();
        
        // Verify CSRF token
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate passwords match
        if ($newPassword !== $confirmPassword) {
            $this->sendJsonResponse(false, 'New passwords do not match');
            return;
        }
        
        // Change password
        $userId = $this->authService->getCurrentUserId();
        $result = $this->authService->changePassword($userId, $currentPassword, $newPassword);
        
        $this->sendJsonResponse($result['success'], $result['message']);
    }
    
    /**
     * Check authentication status (for API)
     */
    public function checkAuth() {
        if ($this->authService->isLoggedIn()) {
            $this->sendJsonResponse(true, 'Authenticated', [
                'user_id' => $this->authService->getCurrentUserId(),
                'role_id' => $this->authService->getCurrentUserRole()
            ]);
        } else {
            $this->sendJsonResponse(false, 'Not authenticated');
        }
    }
    
    /**
     * Send JSON response
     */
    private function sendJsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        
        $response = [
            'success' => $success,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response);
        exit();
    }
}