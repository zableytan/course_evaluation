<?php
/**
 * Create Admin User Script
 * Creates the initial admin user for the system
 * 
 * Usage: php scripts/create-admin.php
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/services/EncryptionService.php';

class AdminCreator {
    private $db;
    private $encryption;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->encryption = new EncryptionService();
    }
    
    public function create() {
        echo "Creating admin user...\n\n";
        
        try {
            // Check if roles exist
            $roles = $this->db->fetchAll("SELECT * FROM roles");
            
            if (empty($roles)) {
                echo "Creating default roles...\n";
                $this->createDefaultRoles();
            }
            
            // Check if permissions exist
            $permissions = $this->db->fetchAll("SELECT COUNT(*) as total FROM permissions");
            
            if ($permissions[0]['total'] == 0) {
                echo "Creating default permissions...\n";
                $this->createDefaultPermissions();
            }
            
            // Check if admin user exists
            $existingAdmin = $this->db->fetch(
                "SELECT user_id FROM users WHERE username = ?",
                ['admin']
            );
            
            if ($existingAdmin) {
                echo "⚠️  Admin user already exists.\n";
                echo "   Username: admin\n";
                echo "   To reset password, delete the user and run this script again.\n\n";
                return;
            }
            
            // Get admin role ID
            $adminRole = $this->db->fetch(
                "SELECT role_id FROM roles WHERE role_name = ?",
                ['Admin']
            );
            
            if (!$adminRole) {
                throw new Exception("Admin role not found");
            }
            
            // Create admin user
            $password = $this->generateSecurePassword();
            $passwordHash = $this->encryption->hashPassword($password);
            
            $userData = [
                'username' => 'admin',
                'email' => 'admin@production.local',
                'password_hash' => $passwordHash,
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'role_id' => $adminRole['role_id'],
                'status' => 'ACTIVE'
            ];
            
            $columns = implode(', ', array_keys($userData));
            $placeholders = implode(', ', array_fill(0, count($userData), '?'));
            
            $sql = "INSERT INTO users ($columns) VALUES ($placeholders)";
            $userId = $this->db->insert($sql, array_values($userData));
            
            // Assign all permissions to admin
            $this->assignAllPermissions($userId);
            
            echo "✅ Admin user created successfully!\n\n";
            echo "   Username: admin\n";
            echo "   Password: $password\n\n";
            echo "⚠️  IMPORTANT: Change this password after first login!\n";
            echo "   Store this password securely.\n\n";
            
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    private function createDefaultRoles() {
        $roles = [
            ['Admin', 100, 'Full system access'],
            ['Manager', 80, 'Management level access'],
            ['Supervisor', 60, 'Supervisor level access'],
            ['Operator', 40, 'Data entry operator'],
            ['Viewer', 20, 'Read-only access'],
            ['Auditor', 30, 'Audit and review access']
        ];
        
        foreach ($roles as $role) {
            $this->db->insert(
                "INSERT INTO roles (role_name, permission_level, description) VALUES (?, ?, ?)",
                $role
            );
        }
        
        echo "  ✓ 6 roles created\n";
    }
    
    private function createDefaultPermissions() {
        $permissions = [
            // Report permissions
            ['CREATE_SMR', 'SMR', 'Create SMR reports'],
            ['EDIT_SMR', 'SMR', 'Edit SMR reports'],
            ['DELETE_SMR', 'SMR', 'Delete SMR reports'],
            ['VIEW_SMR', 'SMR', 'View SMR reports'],
            ['EXPORT_SMR', 'SMR', 'Export SMR reports'],
            
            ['CREATE_IPR', 'IPR', 'Create IPR reports'],
            ['EDIT_IPR', 'IPR', 'Edit IPR reports'],
            ['DELETE_IPR', 'IPR', 'Delete IPR reports'],
            ['VIEW_IPR', 'IPR', 'View IPR reports'],
            
            ['CREATE_DPSI', 'DPSI', 'Create DPSI reports'],
            ['EDIT_DPSI', 'DPSI', 'Edit DPSI reports'],
            ['VIEW_DPSI', 'DPSI', 'View DPSI reports'],
            
            ['CREATE_DPR', 'DPR', 'Create DPR reports'],
            ['EDIT_DPR', 'DPR', 'Edit DPR reports'],
            ['VIEW_DPR', 'DPR', 'View DPR reports'],
            
            ['CREATE_DPRR', 'DPRR', 'Create DPRR reports'],
            ['EDIT_DPRR', 'DPRR', 'Edit DPRR reports'],
            ['VIEW_DPRR', 'DPRR', 'View DPRR reports'],
            
            ['CREATE_MSR', 'MSR', 'Create MSR reports'],
            ['VIEW_MSR', 'MSR', 'View MSR reports'],
            
            ['CREATE_MIB', 'MIB', 'Create MIB reports'],
            ['VIEW_MIB', 'MIB', 'View MIB reports'],
            
            ['CREATE_SDM', 'SDM', 'Create SDM reports'],
            ['VIEW_SDM', 'SDM', 'View SDM reports'],
            
            // Master data permissions
            ['MANAGE_PRODUCTS', 'MasterData', 'Manage products'],
            ['MANAGE_SUPPLIERS', 'MasterData', 'Manage suppliers'],
            ['MANAGE_LOCATIONS', 'MasterData', 'Manage locations'],
            ['MANAGE_EQUIPMENT', 'MasterData', 'Manage equipment'],
            
            // System permissions
            ['MANAGE_USERS', 'Admin', 'Manage users'],
            ['MANAGE_ROLES', 'Admin', 'Manage roles'],
            ['VIEW_AUDIT_LOGS', 'Admin', 'View audit logs'],
            ['SYSTEM_SETTINGS', 'Admin', 'System configuration'],
            
            // Export permissions
            ['EXPORT_EXCEL', 'Export', 'Export to Excel'],
            ['EXPORT_PDF', 'Export', 'Export to PDF'],
            ['EXPORT_CSV', 'Export', 'Export to CSV'],
            
            // Analytics permissions
            ['VIEW_DASHBOARD', 'Analytics', 'View dashboard'],
            ['VIEW_ANALYTICS', 'Analytics', 'View analytics'],
        ];
        
        foreach ($permissions as $perm) {
            $this->db->insert(
                "INSERT INTO permissions (permission_name, module, description) VALUES (?, ?, ?)",
                $perm
            );
        }
        
        echo "  ✓ 34 permissions created\n";
        
        // Assign permissions to roles
        $this->assignDefaultRolePermissions();
    }
    
    private function assignDefaultRolePermissions() {
        $rolePermissions = [
            'Admin' => 'ALL', // Admin gets all permissions
            'Manager' => ['CREATE_SMR', 'EDIT_SMR', 'VIEW_SMR', 'EXPORT_SMR',
                          'CREATE_IPR', 'EDIT_IPR', 'VIEW_IPR',
                          'VIEW_DPSI', 'VIEW_DPR', 'VIEW_DPRR',
                          'VIEW_MSR', 'VIEW_MIB', 'VIEW_SDM',
                          'MANAGE_PRODUCTS', 'MANAGE_SUPPLIERS',
                          'VIEW_DASHBOARD', 'VIEW_ANALYTICS',
                          'EXPORT_EXCEL', 'EXPORT_PDF'],
            'Supervisor' => ['CREATE_SMR', 'VIEW_SMR',
                            'CREATE_IPR', 'VIEW_IPR',
                            'VIEW_DPSI', 'VIEW_DPR',
                            'VIEW_DASHBOARD'],
            'Operator' => ['CREATE_SMR', 'VIEW_SMR',
                          'CREATE_IPR', 'VIEW_IPR'],
            'Viewer' => ['VIEW_SMR', 'VIEW_IPR', 'VIEW_DPSI',
                        'VIEW_DPR', 'VIEW_MSR', 'VIEW_MIB',
                        'VIEW_DASHBOARD'],
            'Auditor' => ['VIEW_SMR', 'VIEW_IPR', 'VIEW_DPSI',
                         'VIEW_DPR', 'VIEW_DPRR', 'VIEW_MSR',
                         'VIEW_MIB', 'VIEW_SDM', 'VIEW_AUDIT_LOGS',
                         'VIEW_DASHBOARD', 'VIEW_ANALYTICS']
        ];
        
        foreach ($rolePermissions as $roleName => $permissions) {
            $role = $this->db->fetch(
                "SELECT role_id FROM roles WHERE role_name = ?",
                [$roleName]
            );
            
            if (!$role) continue;
            
            if ($permissions === 'ALL') {
                // Assign all permissions to admin
                $allPerms = $this->db->fetchAll("SELECT permission_id FROM permissions");
                foreach ($allPerms as $perm) {
                    $this->db->insert(
                        "INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)",
                        [$role['role_id'], $perm['permission_id']]
                    );
                }
            } else {
                // Assign specific permissions
                foreach ($permissions as $permName) {
                    $perm = $this->db->fetch(
                        "SELECT permission_id FROM permissions WHERE permission_name = ?",
                        [$permName]
                    );
                    if ($perm) {
                        $this->db->insert(
                            "INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)",
                            [$role['role_id'], $perm['permission_id']]
                        );
                    }
                }
            }
        }
        
        echo "  ✓ Role permissions assigned\n";
    }
    
    private function assignAllPermissions($userId) {
        $allPerms = $this->db->fetchAll("SELECT permission_id FROM permissions");
        
        foreach ($allPerms as $perm) {
            $this->db->insert(
                "INSERT IGNORE INTO user_permissions (user_id, permission_id) VALUES (?, ?)",
                [$userId, $perm['permission_id']]
            );
        }
    }
    
    private function generateSecurePassword($length = 16) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        $max = strlen($chars) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $max)];
        }
        
        return $password;
    }
}

// Run admin creator
$creator = new AdminCreator();
$creator->create();