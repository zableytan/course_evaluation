<?php
/**
 * User Model
 * Handles user authentication and management
 */

class User extends BaseModel {
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    
    /**
     * Find user by username
     */
    public function findByUsername($username) {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$username]);
    }
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$email]);
    }
    
    /**
     * Get user with role details
     */
    public function getUserWithRole($userId) {
        $sql = "SELECT u.*, r.role_name, r.permission_level 
                FROM {$this->table} u 
                JOIN roles r ON u.role_id = r.role_id 
                WHERE u.user_id = ? AND u.deleted_at IS NULL";
        return $this->db->fetch($sql, [$userId]);
    }
    
    /**
     * Get user permissions
     */
    public function getPermissions($userId) {
        $sql = "SELECT p.permission_name, p.module 
                FROM user_permissions up 
                JOIN permissions p ON up.permission_id = p.permission_id 
                WHERE up.user_id = ?";
        
        $permissions = $this->db->fetchAll($sql, [$userId]);
        
        // Format as associative array
        $formatted = [];
        foreach($permissions as $perm) {
            $formatted[$perm['permission_name']] = $perm['module'];
        }
        
        return $formatted;
    }
    
    /**
     * Check if user has specific permission
     */
    public function hasPermission($userId, $permissionName) {
        $sql = "SELECT COUNT(*) as total 
                FROM user_permissions up 
                JOIN permissions p ON up.permission_id = p.permission_id 
                WHERE up.user_id = ? AND p.permission_name = ?";
        
        $result = $this->db->fetch($sql, [$userId, $permissionName]);
        return ($result['total'] ?? 0) > 0;
    }
    
    /**
     * Update last login time
     */
    public function updateLastLogin($userId) {
        $data = ['last_login' => date('Y-m-d H:i:s')];
        return $this->update($userId, $data);
    }
    
    /**
     * Record failed login attempt
     */
    public function recordFailedLogin($userId) {
        $sql = "UPDATE {$this->table} 
                SET login_attempts = login_attempts + 1,
                    last_failed_login = NOW() 
                WHERE user_id = ?";
        return $this->db->update($sql, [$userId]);
    }
    
    /**
     * Check if account is locked
     */
    public function isAccountLocked($username) {
        $sql = "SELECT login_attempts, last_failed_login 
                FROM {$this->table} 
                WHERE username = ? AND deleted_at IS NULL";
        
        $user = $this->db->fetch($sql, [$username]);
        
        if (!$user) {
            return false;
        }
        
        // Lock after 5 failed attempts
        if ($user['login_attempts'] >= 5) {
            // Check if 15 minutes have passed since last failed attempt
            $lastAttempt = strtotime($user['last_failed_login']);
            if (time() - $lastAttempt < 900) { // 15 minutes
                return true;
            } else {
                // Reset attempts after 15 minutes
                $this->resetLoginAttempts($user['user_id']);
                return false;
            }
        }
        
        return false;
    }
    
    /**
     * Reset login attempts
     */
    private function resetLoginAttempts($userId) {
        $sql = "UPDATE {$this->table} 
                SET login_attempts = 0, 
                    last_failed_login = NULL 
                WHERE user_id = ?";
        return $this->db->update($sql, [$userId]);
    }
    
    /**
     * Create new user with hashed password
     */
    public function createUser($data) {
        // Hash password if provided
        if (isset($data['password'])) {
            $encryptionService = new EncryptionService();
            $data['password_hash'] = $encryptionService->hashPassword($data['password']);
            unset($data['password']);
        }
        
        return $this->create($data);
    }
}