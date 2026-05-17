<?php
/**
 * Authentication Middleware
 * Protects routes and checks permissions
 */

class AuthMiddleware {
    private $authService;
    
    public function __construct() {
        $this->authService = new AuthService();
    }
    
    /**
     * Check if user is authenticated
     */
    public function handle() {
        // Check remember me token if not logged in
        if (!$this->authService->isLoggedIn()) {
            $this->authService->loginWithRememberToken();
        }
        
        if (!$this->authService->isLoggedIn()) {
            $this->sendUnauthorizedResponse();
            return false;
        }
        
        return true;
    }
    
    /**
     * Check for specific permission
     */
    public function requirePermission($permissionName) {
        if (!$this->handle()) {
            return false;
        }
        
        if (!$this->authService->hasPermission($permissionName)) {
            $this->sendForbiddenResponse();
            return false;
        }
        
        return true;
    }
    
    /**
     * Check for any of the specified permissions
     */
    public function requireAnyPermission($permissionNames) {
        if (!$this->handle()) {
            return false;
        }
        
        if (!$this->authService->hasAnyPermission($permissionNames)) {
            $this->sendForbiddenResponse();
            return false;
        }
        
        return true;
    }
    
    /**
     * Check for admin role
     */
    public function requireAdmin() {
        if (!$this->handle()) {
            return false;
        }
        
        $roleId = $this->authService->getCurrentUserRole();
        
        // Admin roles are typically 1 or 2
        if (!in_array($roleId, [1, 2])) {
            $this->sendForbiddenResponse();
            return false;
        }
        
        return true;
    }
    
    /**
     * Get current user ID
     */
    public function getCurrentUserId() {
        return $this->authService->getCurrentUserId();
    }
    
    /**
     * Send unauthorized response
     */
    private function sendUnauthorizedResponse() {
        // For AJAX requests
        if ($this->isAjaxRequest()) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode([
                'success' => false,
                'message' => 'Authentication required'
            ]);
            exit();
        }
        
        // For regular requests
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
        header('Location: /login');
        exit();
    }
    
    /**
     * Send forbidden response
     */
    private function sendForbiddenResponse() {
        // For AJAX requests
        if ($this->isAjaxRequest()) {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode([
                'success' => false,
                'message' => 'Access denied. Insufficient permissions.'
            ]);
            exit();
        }
        
        // For regular requests
        header('HTTP/1.1 403 Forbidden');
        die('Access Denied: You do not have permission to access this resource.');
    }
    
    /**
     * Check if request is AJAX
     */
    private function isAjaxRequest() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}