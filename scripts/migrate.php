<?php
/**
 * Database Migration Script
 * Creates all 14 tables for the Production Management System
 * 
 * Usage: php scripts/migrate.php
 */

// Load environment variables
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/Database.php';

class Migration {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Run all migrations
     */
    public function run() {
        echo "Starting database migration...\n\n";
        
        try {
            $this->db->beginTransaction();
            
            // Create tables in order (respecting foreign keys)
            $this->createRolesTable();
            $this->createUsersTable();
            $this->createPermissionsTable();
            $this->createRolePermissionsTable();
            $this->createUserPermissionsTable();
            $this->createProductsTable();
            $this->createSuppliersTable();
            $this->createLocationsTable();
            $this->createEquipmentTable();
            $this->createSMRReportsTable();
            $this->createIPRReportsTable();
            $this->createDPSIReportsTable();
            $this->createDPRReportsTable();
            $this->createDPRRReportsTable();
            $this->createMSRReportsTable();
            $this->createMIBReportsTable();
            $this->createSDMReportsTable();
            $this->createAuditLogsTable();
            $this->createRememberTokensTable();
            
            $this->db->commit();
            
            echo "\n✅ Migration completed successfully!\n";
            echo "All 14 core tables + 2 support tables created.\n\n";
            
        } catch (Exception $e) {
            $this->db->rollback();
            echo "\n❌ Migration failed: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    
    /**
     * Create roles table
     */
    private function createRolesTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS roles (
                role_id INT AUTO_INCREMENT PRIMARY KEY,
                role_name VARCHAR(50) NOT NULL UNIQUE,
                permission_level INT NOT NULL DEFAULT 0,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                INDEX idx_role_name (role_name),
                INDEX idx_permission_level (permission_level)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ roles table created\n";
    }
    
    /**
     * Create users table
     */
    private function createUsersTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS users (
                user_id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                first_name VARCHAR(50),
                last_name VARCHAR(50),
                role_id INT NOT NULL,
                status ENUM('ACTIVE', 'INACTIVE', 'LOCKED') DEFAULT 'ACTIVE',
                login_attempts INT DEFAULT 0,
                last_login TIMESTAMP NULL,
                last_failed_login TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE RESTRICT,
                INDEX idx_username (username),
                INDEX idx_email (email),
                INDEX idx_role_id (role_id),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ users table created\n";
    }
    
    /**
     * Create permissions table
     */
    private function createPermissionsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS permissions (
                permission_id INT AUTO_INCREMENT PRIMARY KEY,
                permission_name VARCHAR(100) NOT NULL UNIQUE,
                module VARCHAR(50) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_permission_name (permission_name),
                INDEX idx_module (module)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ permissions table created\n";
    }
    
    /**
     * Create role_permissions table
     */
    private function createRolePermissionsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS role_permissions (
                role_permission_id INT AUTO_INCREMENT PRIMARY KEY,
                role_id INT NOT NULL,
                permission_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE,
                FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE,
                UNIQUE KEY unique_role_permission (role_id, permission_id),
                INDEX idx_role_id (role_id),
                INDEX idx_permission_id (permission_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ role_permissions table created\n";
    }
    
    /**
     * Create user_permissions table
     */
    private function createUserPermissionsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS user_permissions (
                user_permission_id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                permission_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE,
                UNIQUE KEY unique_user_permission (user_id, permission_id),
                INDEX idx_user_id (user_id),
                INDEX idx_permission_id (permission_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ user_permissions table created\n";
    }
    
    /**
     * Create products table (Master Data)
     */
    private function createProductsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS products (
                product_id INT AUTO_INCREMENT PRIMARY KEY,
                product_code VARCHAR(20) NOT NULL UNIQUE,
                product_name VARCHAR(100) NOT NULL,
                category VARCHAR(50),
                unit VARCHAR(20) DEFAULT 'KG',
                description TEXT,
                standard_price DECIMAL(12,2) DEFAULT 0.00,
                reorder_level DECIMAL(12,2) DEFAULT 0.00,
                status ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                INDEX idx_product_code (product_code),
                INDEX idx_category (category),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ products table created\n";
    }
    
    /**
     * Create suppliers table (Master Data)
     */
    private function createSuppliersTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS suppliers (
                supplier_id INT AUTO_INCREMENT PRIMARY KEY,
                supplier_code VARCHAR(20) NOT NULL UNIQUE,
                supplier_name VARCHAR(100) NOT NULL,
                contact_person VARCHAR(100),
                contact_number VARCHAR(20),
                email VARCHAR(100),
                address TEXT,
                city VARCHAR(50),
                province VARCHAR(50),
                category VARCHAR(50),
                rating DECIMAL(3,2) DEFAULT 0.00,
                bank_details_encrypted TEXT,
                status ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE',
                remarks TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                INDEX idx_supplier_code (supplier_code),
                INDEX idx_category (category),
                INDEX idx_status (status),
                INDEX idx_rating (rating)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ suppliers table created\n";
    }
    
    /**
     * Create locations table (Master Data)
     */
    private function createLocationsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS locations (
                location_id INT AUTO_INCREMENT PRIMARY KEY,
                location_code VARCHAR(20) NOT NULL UNIQUE,
                location_name VARCHAR(100) NOT NULL,
                location_type ENUM('WAREHOUSE', 'PRODUCTION', 'STORAGE', 'RECEIVING') DEFAULT 'STORAGE',
                address TEXT,
                capacity DECIMAL(12,2) DEFAULT 0.00,
                unit VARCHAR(20) DEFAULT 'KG',
                status ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE',
                remarks TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                INDEX idx_location_code (location_code),
                INDEX idx_location_type (location_type),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ locations table created\n";
    }
    
    /**
     * Create equipment table (Master Data)
     */
    private function createEquipmentTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS equipment (
                equipment_id INT AUTO_INCREMENT PRIMARY KEY,
                equipment_code VARCHAR(20) NOT NULL UNIQUE,
                equipment_name VARCHAR(100) NOT NULL,
                equipment_type VARCHAR(50),
                location_id INT,
                status ENUM('OPERATIONAL', 'MAINTENANCE', 'OUT_OF_SERVICE') DEFAULT 'OPERATIONAL',
                last_maintenance DATE,
                next_maintenance DATE,
                remarks TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (location_id) REFERENCES locations(location_id) ON DELETE SET NULL,
                INDEX idx_equipment_code (equipment_code),
                INDEX idx_equipment_type (equipment_type),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ equipment table created\n";
    }
    
    /**
     * Create SMR reports table
     */
    private function createSMRReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS smr_reports (
                smr_id INT AUTO_INCREMENT PRIMARY KEY,
                production_date DATE NOT NULL,
                smr_rr_number VARCHAR(20) NOT NULL,
                supplier_id INT NOT NULL,
                product_id INT,
                qty_processed_less_rip DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                natural_ripe_qty DECIMAL(12,2) DEFAULT 0.00,
                bip_qty DECIMAL(12,2) DEFAULT 0.00,
                percentage_recovery DECIMAL(5,2) GENERATED ALWAYS AS (
                    CASE 
                        WHEN qty_processed_less_rip > 0 
                        THEN ROUND(((qty_processed_less_rip - natural_ripe_qty - bip_qty) / qty_processed_less_rip) * 100, 2)
                        ELSE 0 
                    END
                ) STORED,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE RESTRICT,
                FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_production_date (production_date),
                INDEX idx_supplier_id (supplier_id),
                INDEX idx_smr_rr_number (smr_rr_number),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ smr_reports table created (with calculated recovery %)\n";
    }
    
    /**
     * Create IPR reports table
     */
    private function createIPRReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS ipr_reports (
                ipr_id INT AUTO_INCREMENT PRIMARY KEY,
                production_date DATE NOT NULL,
                supplier_id INT NOT NULL,
                product_id INT,
                tibaginol_kg DECIMAL(12,2) DEFAULT 0.00,
                bruises_kg DECIMAL(12,2) DEFAULT 0.00,
                waste_kg DECIMAL(12,2) DEFAULT 0.00,
                piyasot_kg DECIMAL(12,2) DEFAULT 0.00,
                total_rejection DECIMAL(12,2) GENERATED ALWAYS AS (
                    tibaginol_kg + bruises_kg + waste_kg
                ) STORED,
                overall_total DECIMAL(12,2) GENERATED ALWAYS AS (
                    tibaginol_kg + bruises_kg + waste_kg + piyasot_kg
                ) STORED,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE RESTRICT,
                FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_production_date (production_date),
                INDEX idx_supplier_id (supplier_id),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ ipr_reports table created (with calculated totals)\n";
    }
    
    /**
     * Create DPSI reports table
     */
    private function createDPSIReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS dpsi_reports (
                dpsi_id INT AUTO_INCREMENT PRIMARY KEY,
                production_date DATE NOT NULL,
                shift VARCHAR(20),
                regular_rm_kg DECIMAL(12,2) DEFAULT 0.00,
                ripped_kg DECIMAL(12,2) DEFAULT 0.00,
                total_rm DECIMAL(12,2) GENERATED ALWAYS AS (
                    regular_rm_kg + ripped_kg
                ) STORED,
                ribbon DECIMAL(12,2) DEFAULT 0.00,
                sauce DECIMAL(12,2) DEFAULT 0.00,
                slice DECIMAL(12,2) DEFAULT 0.00,
                mat_btn DECIMAL(12,2) DEFAULT 0.00,
                class_b DECIMAL(12,2) DEFAULT 0.00,
                qa_qty DECIMAL(12,2) DEFAULT 0.00,
                excess_new DECIMAL(12,2) DEFAULT 0.00,
                excess_old DECIMAL(12,2) DEFAULT 0.00,
                total_output DECIMAL(12,2) GENERATED ALWAYS AS (
                    ribbon + sauce + slice + mat_btn + class_b + qa_qty + excess_new + excess_old
                ) STORED,
                beginning_balance DECIMAL(12,2) DEFAULT 0.00,
                daily_receipts DECIMAL(12,2) DEFAULT 0.00,
                daily_outputs DECIMAL(12,2) DEFAULT 0.00,
                ending_balance DECIMAL(12,2) GENERATED ALWAYS AS (
                    beginning_balance + daily_receipts - daily_outputs
                ) STORED,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_production_date (production_date),
                INDEX idx_shift (shift),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ dpsi_reports table created (with calculated totals)\n";
    }
    
    /**
     * Create DPR reports table
     */
    private function createDPRReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS dpr_reports (
                dpr_id INT AUTO_INCREMENT PRIMARY KEY,
                production_date DATE NOT NULL,
                shift VARCHAR(20),
                product_id INT,
                pieces INT DEFAULT 0,
                cases DECIMAL(12,2) DEFAULT 0.00,
                rejections DECIMAL(12,2) DEFAULT 0.00,
                total_kg DECIMAL(12,2) DEFAULT 0.00,
                production_line VARCHAR(50),
                operator_name VARCHAR(100),
                start_time TIME,
                end_time TIME,
                downtime_minutes INT DEFAULT 0,
                efficiency_rate DECIMAL(5,2),
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_production_date (production_date),
                INDEX idx_product_id (product_id),
                INDEX idx_shift (shift),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ dpr_reports table created\n";
    }
    
    /**
     * Create DPRR reports table
     */
    private function createDPRRReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS dprr_reports (
                dprr_id INT AUTO_INCREMENT PRIMARY KEY,
                production_date DATE NOT NULL,
                worker_name VARCHAR(100) NOT NULL,
                product_id INT,
                cases DECIMAL(12,2) DEFAULT 0.00,
                case_price DECIMAL(12,2) DEFAULT 0.00,
                scess_packing DECIMAL(12,2) DEFAULT 0.00,
                qa_rejection DECIMAL(12,2) DEFAULT 0.00,
                old_packs DECIMAL(12,2) DEFAULT 0.00,
                total_compensation DECIMAL(12,2) GENERATED ALWAYS AS (
                    (cases * case_price) + scess_packing - qa_rejection + old_packs
                ) STORED,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_production_date (production_date),
                INDEX idx_worker_name (worker_name),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ dprr_reports table created (with calculated compensation)\n";
    }
    
    /**
     * Create MSR reports table
     */
    private function createMSRReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS msr_reports (
                msr_id INT AUTO_INCREMENT PRIMARY KEY,
                report_month DATE NOT NULL,
                mwb_produced_kg DECIMAL(12,2) DEFAULT 0.00,
                total_cost_php DECIMAL(12,2) DEFAULT 0.00,
                cost_per_kg DECIMAL(12,2) GENERATED ALWAYS AS (
                    CASE 
                        WHEN mwb_produced_kg > 0 
                        THEN ROUND(total_cost_php / mwb_produced_kg, 2)
                        ELSE 0 
                    END
                ) STORED,
                consumption_firewood_kg DECIMAL(12,2) DEFAULT 0.00,
                firewood_per_kg DECIMAL(12,2) GENERATED ALWAYS AS (
                    CASE 
                        WHEN mwb_produced_kg > 0 
                        THEN ROUND(consumption_firewood_kg / mwb_produced_kg, 2)
                        ELSE 0 
                    END
                ) STORED,
                electricity_cost DECIMAL(12,2) DEFAULT 0.00,
                labor_cost DECIMAL(12,2) DEFAULT 0.00,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_report_month (report_month),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ msr_reports table created (with calculated cost per kg)\n";
    }
    
    /**
     * Create MIB reports table
     */
    private function createMIBReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS mib_reports (
                mib_id INT AUTO_INCREMENT PRIMARY KEY,
                report_date DATE NOT NULL,
                green_cardava DECIMAL(12,2) DEFAULT 0.00,
                regular_rm DECIMAL(12,2) DEFAULT 0.00,
                class_b DECIMAL(12,2) DEFAULT 0.00,
                total_received DECIMAL(12,2) GENERATED ALWAYS AS (
                    green_cardava + regular_rm + class_b
                ) STORED,
                add_carry_over DECIMAL(12,2) DEFAULT 0.00,
                total_on_hand DECIMAL(12,2) GENERATED ALWAYS AS (
                    green_cardava + regular_rm + class_b + add_carry_over
                ) STORED,
                less_ripe_processed DECIMAL(12,2) DEFAULT 0.00,
                less_ripe_nat_2 DECIMAL(12,2) DEFAULT 0.00,
                total_consumed DECIMAL(12,2) GENERATED ALWAYS AS (
                    less_ripe_processed + less_ripe_nat_2
                ) STORED,
                ending_balance DECIMAL(12,2) GENERATED ALWAYS AS (
                    (green_cardava + regular_rm + class_b + add_carry_over) - 
                    (less_ripe_processed + less_ripe_nat_2)
                ) STORED,
                forecast_next_day DECIMAL(12,2) DEFAULT 0.00,
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_report_date (report_date),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ mib_reports table created (with calculated inventory balances)\n";
    }
    
    /**
     * Create SDM reports table
     */
    private function createSDMReportsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS sdm_reports (
                sdm_id INT AUTO_INCREMENT PRIMARY KEY,
                delivery_date DATE NOT NULL,
                supplier_id INT NOT NULL,
                po_number VARCHAR(50),
                expected_qty DECIMAL(12,2) DEFAULT 0.00,
                delivered_qty DECIMAL(12,2) DEFAULT 0.00,
                variance_qty DECIMAL(12,2) GENERATED ALWAYS AS (
                    delivered_qty - expected_qty
                ) STORED,
                delivery_status ENUM('ON_TIME', 'LATE', 'PARTIAL', 'CANCELLED') DEFAULT 'ON_TIME',
                remarks TEXT,
                created_by INT NOT NULL,
                updated_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL DEFAULT NULL,
                FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE RESTRICT,
                FOREIGN KEY (created_by) REFERENCES users(user_id),
                FOREIGN KEY (updated_by) REFERENCES users(user_id),
                INDEX idx_delivery_date (delivery_date),
                INDEX idx_supplier_id (supplier_id),
                INDEX idx_delivery_status (delivery_status),
                INDEX idx_deleted_at (deleted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ sdm_reports table created (with calculated variance)\n";
    }
    
    /**
     * Create audit_logs table
     */
    private function createAuditLogsTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS audit_logs (
                audit_id BIGINT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                action VARCHAR(50) NOT NULL,
                table_name VARCHAR(50) NULL DEFAULT NULL,
                record_id INT NULL DEFAULT NULL,
                old_values TEXT,
                new_values TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                details TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
                INDEX idx_user_id (user_id),
                INDEX idx_action (action),
                INDEX idx_table_name (table_name),
                INDEX idx_record_id (record_id),
                INDEX idx_created_at (created_at),
                INDEX idx_table_record (table_name, record_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ audit_logs table created\n";
    }
    
    /**
     * Create remember_tokens table (for "Remember Me" functionality)
     */
    private function createRememberTokensTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS remember_tokens (
                token_id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                token VARCHAR(64) NOT NULL,
                expires_at TIMESTAMP NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                INDEX idx_token (token),
                INDEX idx_user_id (user_id),
                INDEX idx_expires_at (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->exec($sql);
        echo "  ✓ remember_tokens table created\n";
    }
}

// Run migration
try {
    $migration = new Migration();
    $migration->run();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}