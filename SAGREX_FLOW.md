# PRODUCTION MANAGEMENT SYSTEM - DEVELOPER'S QUICK START GUIDE

**For:** Development Team  
**Purpose:** Rapid onboarding and implementation reference  
**Last Updated:** May 17, 2026

---

## 🚀 QUICK START IN 5 MINUTES

### What You Need to Know
1. **9 Modules** integrated into single PHP/MySQL application
2. **14 Database Tables** with 50+ calculated fields
3. **8 Different Report Types** (SMR, IPR, DPSI, DPR, DPRR, MSR, MIB, SDM)
4. **6 User Roles** with granular permission system
5. **Enterprise Security** with encryption, audit logs, RBAC

### Core Files You'll Work With

```
Database Layer:
├─ config/Database.php          → PDO connections
├─ app/models/*.php             → 14 model classes
└─ Database Schema (provided)    → 14 tables

Business Logic:
├─ app/controllers/*.php         → 12 controllers
├─ app/services/*.php            → 8 services
└─ app/middleware/*.php          → 5 middleware classes

Views:
├─ views/layout/                 → Master layout
├─ views/reports/                → 8 report views
└─ views/admin/                  → Admin panels

API:
└─ api/v1/*.php                  → 30+ endpoints
```

---

## 📋 DEVELOPER CHECKLIST - WEEK 1

### Day 1: Environment Setup
- [ ] Clone repository from Git
- [ ] Install PHP 8.2+ locally
- [ ] Install MySQL 8.0+ locally
- [ ] Install Composer
- [ ] Copy `.env.example` to `.env`
- [ ] Install dependencies: `composer install`
- [ ] Generate encryption key
- [ ] Test database connection

### Day 2-3: Database Setup
- [ ] Create MySQL database
- [ ] Run migration script: `php scripts/migrate.php`
- [ ] Seed test data: `php scripts/seed.php`
- [ ] Create admin user: `php scripts/create-admin.php`
- [ ] Verify all 14 tables created
- [ ] Verify indexes on all tables
- [ ] Test sample queries on each table

### Day 4-5: Code Review & Architecture
- [ ] Review database schema documentation
- [ ] Study Model-View-Controller structure
- [ ] Understand middleware flow
- [ ] Review security implementation (encryption, hashing)
- [ ] Study RBAC permission system
- [ ] Review validation & sanitization approach
- [ ] Plan development sprint

---

## 🔑 CRITICAL FILE REFERENCES

### Models You'll Extend
```php
// Base Model for all reports
app/models/Report.php
├─ validate()                // Override for specific rules
├─ calculate()               // Override for formulas
└─ create(), update(), etc.  // Inherited methods

// Specific Report Models
app/models/SMRReport.php     // Supplier monitoring
app/models/IPRReport.php     // In-process reject
app/models/DPSIReport.php    // Daily production summary
app/models/DPRReport.php     // Daily production detail
app/models/DPRRReport.php    // Piece rate
app/models/MSRReport.php     // Monthly summary
app/models/MIBReport.php     // RM inventory
app/models/SDMReport.php     // Supplier delivery
```

### Controllers You'll Implement
```php
app/controllers/
├─ AuthController.php         // Login/logout
├─ SMRController.php          // SMR CRUD
├─ IPRController.php          // IPR CRUD
├─ DPSIController.php         // DPSI CRUD
├─ DPRController.php          // DPR CRUD
├─ DPRRController.php         // DPRR CRUD
├─ MSRController.php          // MSR CRUD
├─ MIBController.php          // MIB CRUD
├─ SDMController.php          // SDM CRUD
├─ InventoryController.php    // Stock management
├─ ReportController.php       // Analytics & exports
└─ AdminController.php        // User & system management
```

### Services You'll Use
```php
app/services/
├─ AuthService.php            // Login, permissions
├─ ValidationService.php       // Input validation
├─ EncryptionService.php      // AES-256 encryption
├─ ReportService.php          // Report generation
├─ InventoryService.php       // Stock movements
├─ CalculationService.php     // Formula calculations
├─ ExportService.php          // Excel/PDF/CSV
└─ EmailService.php           // Email sending
```

---

## 📊 DATABASE QUICK REFERENCE

### 14 Core Tables

```
USER MANAGEMENT (3 tables):
├─ users              → 10 fields (username, email, password_hash, role_id)
├─ roles              → 4 fields (role_id, role_name, permission_level)
└─ permissions        → 5 fields (permission_id, permission_name, module)

MASTER DATA (4 tables):
├─ products           → 9 fields (product_code, name, category, unit)
├─ suppliers          → 14 fields (supplier_code, name, category, rating)
├─ locations          → 9 fields (location_code, name, type, capacity)
└─ equipment          → 9 fields (equipment_code, name, type, status)

REPORTS (8 tables):
├─ smr_reports        → 12 fields (includes calculated recovery %)
├─ ipr_reports        → 12 fields (includes total rejection)
├─ dpsi_reports       → 15 fields (includes inventory balance)
├─ dpr_reports        → 13 fields (pieces, cases, rejections)
├─ dprr_reports       → 12 fields (includes compensation total)
├─ msr_reports        → 11 fields (monthly aggregates)
├─ mib_reports        → 12 fields (inventory with forecast)
└─ sdm_reports        → 9 fields (delivery tracking)

AUDIT & LOGGING (1 table):
└─ audit_logs         → 9 fields (user, action, old/new values, IP)
```

### Key Field Patterns

```
CODES (Unique identifiers):
├─ product_code       → 'PRD-20240101' (auto-generated)
├─ supplier_code      → 'SUP-000001' (auto-generated)
├─ location_code      → 'LOC-000001' (auto-generated)
└─ rr_number          → '19-0913' (supplier RR format)

QUANTITIES (DECIMAL 12,2):
├─ regular_rm_kg      → 16,653.50
├─ recovery_pct       → 50.08%
├─ total_kg           → 2,548.00
└─ Must use DECIMAL not FLOAT for precision

DATES (DATE format):
├─ production_date    → '2024-01-06'
├─ delivery_date      → '2024-01-06'
└─ Cannot be future dates

ENUMS (Fixed values):
├─ status             → 'ACTIVE' | 'INACTIVE'
├─ delivery_status    → 'ON_TIME' | 'LATE' | 'PARTIAL' | 'CANCELLED'
└─ transaction_type   → 'IN' | 'OUT' | 'TRANSFER' | 'ADJUSTMENT'
```

---

## 🔐 SECURITY QUICK CHECKLIST

### Before Each Commit
- [ ] No hardcoded passwords in code
- [ ] No API keys in files (use .env)
- [ ] All inputs validated with ValidationService
- [ ] All SQL queries use prepared statements (PDO)
- [ ] Sensitive data encrypted with EncryptionService
- [ ] CSRF tokens on all forms
- [ ] Proper error messages (no stack traces to users)
- [ ] Audit logs created for all CRUD operations

### Required Security Functions

```php
// Password hashing
EncryptionService::hashPassword($password)

// Password verification
EncryptionService::verifyPassword($password, $hash)

// Sensitive data encryption
$encryption = new EncryptionService();
$encrypted = $encryption->encrypt($plaintext);
$plaintext = $encryption->decrypt($ciphertext);

// Input validation
$validator = new ValidationService();
$validator->validateEmail($email)
$validator->validateDate($date)
$validator->validateFloat($value)
$validator->sanitizeString($input)

// CSRF token generation
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Prepared statements
$stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
```

---

## 📈 CALCULATION FORMULAS - DEVELOPER REFERENCE

### SMR Report
```php
// Recovery percentage
$percentage_recovery = round(
    (($qty_processed - $natural_ripe - $bip) / $qty_processed) * 100,
    2
);
```

### IPR Report
```php
// Total rejection
$total_rejection = $tibaginol_kg + $bruises_kg + $waste_kg;

// Overall total (with piyasot)
$overall_total = $total_rejection + $piyasot_kg;
```

### DPSI Report
```php
// Total RM processed
$total_rm = $regular_rm_kg + $ripped_kg;

// Total output
$total_output = $ribbon + $sauce + $slice + $mat_btn + 
                $class_b + $qa_qty + $excess_new + $excess_old;

// Inventory balance
$ending_balance = $beginning_balance + $daily_receipts - $daily_outputs;
```

### DPRR Report
```php
// Total compensation
$total_compensation = ($cases * $case_price) + 
                      $scess_packing - 
                      $qa_rejection + 
                      $old_packs;
```

### MSR Report
```php
// Cost per kg
$cost_per_kg = $total_cost_php / $mwb_produced_kg;

// Firewood efficiency
$firewood_per_kg = $consumption_firewood_kg / $mwb_produced_kg;
```

### MIB Report
```php
// Total RM received
$total_received = $green_cardava + $regular_rm + $class_b;

// Total on hand
$total_on_hand = $total_received + $add_carry_over;

// Consumed
$total_consumed = $less_ripe_processed + $less_ripe_nat_2;

// Ending balance
$ending_balance = $total_on_hand - $total_consumed;
```

---

## 🔗 API ENDPOINTS - QUICK REFERENCE

### Authentication API
```
POST   /api/v1/auth/login              Login user
POST   /api/v1/auth/logout             Logout user
POST   /api/v1/auth/refresh-token      Refresh JWT
POST   /api/v1/auth/two-factor         Submit OTP
GET    /api/v1/auth/verify             Verify token
```

### Reports API
```
GET    /api/v1/reports/smr             List SMR reports
POST   /api/v1/reports/smr             Create SMR
GET    /api/v1/reports/ipr             List IPR reports
POST   /api/v1/reports/ipr             Create IPR
GET    /api/v1/reports/dpsi            List DPSI reports
POST   /api/v1/reports/dpsi            Create DPSI
GET    /api/v1/reports/dpr             List DPR reports
POST   /api/v1/reports/dpr             Create DPR
GET    /api/v1/reports/dprr            List DPRR reports
POST   /api/v1/reports/dprr            Create DPRR
GET    /api/v1/reports/msr             List MSR reports
POST   /api/v1/reports/msr             Create MSR
GET    /api/v1/reports/mib             List MIB reports
POST   /api/v1/reports/mib             Create MIB
GET    /api/v1/reports/sdm             List SDM reports
POST   /api/v1/reports/sdm             Create SDM
```

### Master Data API
```
GET    /api/v1/products                List products
POST   /api/v1/products                Create product
PUT    /api/v1/products/{id}           Update product
DELETE /api/v1/products/{id}           Delete product

GET    /api/v1/suppliers               List suppliers
POST   /api/v1/suppliers               Create supplier
PUT    /api/v1/suppliers/{id}          Update supplier
DELETE /api/v1/suppliers/{id}          Delete supplier

GET    /api/v1/locations               List locations
POST   /api/v1/locations               Create location
PUT    /api/v1/locations/{id}          Update location
DELETE /api/v1/locations/{id}          Delete location
```

### Inventory API
```
GET    /api/v1/inventory/balance       Get stock balance
POST   /api/v1/inventory/transaction   Record movement
GET    /api/v1/inventory/transactions  List movements
GET    /api/v1/inventory/variance      Variance report
POST   /api/v1/inventory/count         Physical count
```

### Analytics API
```
GET    /api/v1/analytics/dashboard           Dashboard KPIs
GET    /api/v1/analytics/production-trend    Production trend
GET    /api/v1/analytics/supplier-performance Supplier ranking
GET    /api/v1/analytics/quality-metrics     Quality dashboard
GET    /api/v1/analytics/financial           Financial metrics
```

---

## 🎯 COMMON TASKS & CODE SNIPPETS

### Task 1: Create a New Report Entry
```php
// In Controller
$reportModel = new SMRReport();
$data = [
    'production_date' => '2024-01-06',
    'smr_rr_number' => '19-0913',
    'supplier_id' => 1,
    'qty_processed_less_rip' => 522.50,
    'natural_ripe_qty' => 0,
    'bip_qty' => 0,
    'created_by' => $_SESSION['user_id']
];

try {
    $id = $reportModel->create($data);
    // Returns calculated recovery percentage automatically
    return json_encode(['success' => true, 'id' => $id]);
} catch(Exception $e) {
    return json_encode(['success' => false, 'error' => $e->getMessage()]);
}
```

### Task 2: Query With Filters
```php
// Get reports for date range
$filters = [
    'date_from' => '2024-01-01',
    'date_to' => '2024-01-31',
    'supplier_id' => 5
];

$reports = $reportModel->getFiltered($filters, $page = 1, $limit = 20);
```

### Task 3: Update Report With Audit Trail
```php
// Update automatically logs old vs new values
$updateData = [
    'remarks' => 'Updated information',
    'updated_by' => $_SESSION['user_id']
];

$reportModel->update($reportId, $updateData);
// Audit log created automatically
```

### Task 4: Validate User Permissions
```php
// Check permission before action
$authService = new AuthService();
if(!$authService->hasPermission('CREATE_REPORTS')) {
    header("HTTP/1.1 403 Forbidden");
    die("Access Denied");
}
```

### Task 5: Encrypt Sensitive Data
```php
// Supplier bank details
$encryption = new EncryptionService();
$supplier['bank_details_encrypted'] = 
    $encryption->encrypt(json_encode($bankDetails));

// Later: decrypt
$decrypted = $encryption->decrypt($supplier['bank_details_encrypted']);
$bankDetails = json_decode($decrypted, true);
```

### Task 6: Export Report to Excel
```php
// In Controller
$exportService = new ExportService();
$reports = $reportModel->getFiltered($filters);
$filename = $exportService->toExcel(
    $reports,
    'SMR_Report_' . date('Y-m-d')
);
header('Content-Disposition: attachment; filename="' . $filename . '"');
```

---

## 🧪 TESTING CHECKLIST

### Unit Tests to Write
```php
// tests/Unit/ValidationServiceTest.php
├─ testValidateEmail()
├─ testValidateDate()
├─ testValidatePositiveNumber()
└─ testSanitizeString()

// tests/Unit/EncryptionServiceTest.php
├─ testEncryptDecrypt()
├─ testHashPassword()
└─ testVerifyPassword()

// tests/Unit/SMRReportTest.php
├─ testValidationRules()
├─ testCalculateRecovery()
└─ testDuplicateRRNumber()
```

### Integration Tests to Write
```php
// tests/Integration/AuthServiceTest.php
├─ testLoginSuccess()
├─ testLoginFailure()
├─ testAccountLockout()
└─ testSessionTimeout()

// tests/Integration/ReportCRUDTest.php
├─ testCreateReport()
├─ testReadReport()
├─ testUpdateReport()
├─ testDeleteReport()
└─ testAuditLogCreation()
```

### Manual Testing Checklist
- [ ] Login with valid credentials
- [ ] Login with invalid credentials (test lockout)
- [ ] Create report (verify calculations)
- [ ] Update report (verify audit trail)
- [ ] Delete report (verify soft-delete/hard-delete)
- [ ] Export to Excel (verify formatting)
- [ ] Export to PDF (verify layout)
- [ ] Test with different user roles (RBAC)
- [ ] Test mobile responsiveness
- [ ] Test with large datasets (1000+ records)

---

## 🐛 DEBUGGING TIPS

### Common Issues & Solutions

**Issue: Database Connection Failed**
```php
// Check .env settings
DB_HOST=localhost
DB_NAME=production_management
DB_USER=root
DB_PASSWORD=correct_password

// Test connection
$db = Database::getInstance();
$result = $db->fetch("SELECT 1");
```

**Issue: Permission Denied Error**
```php
// Verify user has permission
$user = $this->userModel->findById($_SESSION['user_id']);
$permissions = $this->userModel->getPermissions($_SESSION['user_id']);
// Check if permission exists in array

// Check role_permissions table
SELECT * FROM role_permissions WHERE role_id = 3;
```

**Issue: Calculation Shows Wrong Value**
```php
// Verify decimal precision
$value1 = 522.50;  // DECIMAL(12,2)
$value2 = 0.00;
$result = round(($value1 - $value2) / $value1 * 100, 2);

// Check for division by zero
if($total > 0) {
    $percentage = ($processed / $total) * 100;
}
```

**Issue: Audit Log Not Creating**
```php
// Verify audit_logs table exists
SHOW TABLES LIKE 'audit_logs';

// Check error_logs for details
SELECT * FROM error_logs ORDER BY timestamp DESC LIMIT 10;

// Verify method calls logAudit()
$this->logAudit($userId, 'CREATE', $table, null, null, $data);
```

---

## 📚 USEFUL MYSQL QUERIES

```sql
-- Get total records per table
SELECT 'smr_reports' as table_name, COUNT(*) as total FROM smr_reports
UNION ALL
SELECT 'ipr_reports', COUNT(*) FROM ipr_reports
UNION ALL
SELECT 'dpsi_reports', COUNT(*) FROM dpsi_reports;

-- Find slow queries
SELECT * FROM mysql.slow_log ORDER BY query_time DESC LIMIT 10;

-- Check table sizes
SELECT 
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.TABLES
WHERE table_schema = 'production_management'
ORDER BY size_mb DESC;

-- Verify all indexes are used
SELECT * FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = 'production_management'
ORDER BY TABLE_NAME, SEQ_IN_INDEX;

-- Find duplicate code/supplier entries
SELECT supplier_code, COUNT(*) FROM suppliers 
GROUP BY supplier_code HAVING COUNT(*) > 1;
```

---

## 📞 QUICK CONTACT REFERENCE

```
Technical Issues:
├─ Database: DBA Team
├─ PHP/Backend: Senior Backend Developer
├─ Frontend: Frontend Lead
└─ DevOps: DevOps Engineer

Business Logic Questions:
├─ Report Specifications: Business Analyst
├─ Calculations: Finance/Production Manager
└─ Workflows: Process Owner

Testing/QA:
└─ QA Lead

Documentation:
└─ Technical Writer
```

---

## ✅ FINAL DEVELOPER CHECKLIST

Before pushing code:
- [ ] Code follows PSR-12 coding standard
- [ ] No hardcoded values (use constants)
- [ ] No SQL injection vulnerabilities
- [ ] Proper error handling (try-catch)
- [ ] Input validation on all forms
- [ ] Output encoding on all displays
- [ ] Database indexes optimized
- [ ] Audit logs for CRUD operations
- [ ] Unit tests passing (80%+ coverage)
- [ ] Integration tests passing
- [ ] Manual testing completed
- [ ] Security review completed
- [ ] Performance acceptable (< 2s load)
- [ ] Documentation updated
- [ ] No debug code or comments left
- [ ] All variables properly initialized

---

**Happy Coding! 🚀**

For more details, refer to:
- Main Specification: PRODUCTION_MANAGEMENT_SYSTEM_SPECIFICATION.md
- Implementation Guide: IMPLEMENTATION_GUIDE_PART1.md
- Field Mapping: FIELD_MAPPING_DATA_DICTIONARY.md
- Executive Summary: EXECUTIVE_SUMMARY_QUICK_REFERENCE.md
