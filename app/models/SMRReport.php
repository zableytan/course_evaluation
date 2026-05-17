<?php
/**
 * SMR Report Model
 * Supplier Monitoring Report - Tracks raw material processing
 */

class SMRReport extends BaseModel {
    protected $table = 'smr_reports';
    protected $primaryKey = 'smr_id';
    
    private $validationService;
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->validationService = new ValidationService();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create new SMR report with validation
     */
    public function createReport($data) {
        try {
            // Validate input data
            if (!$this->validateReportData($data)) {
                return [
                    'success' => false,
                    'errors' => $this->validationService->getErrors()
                ];
            }
            
            // Check for duplicate RR number
            if ($this->isDuplicateRRNumber($data['smr_rr_number'])) {
                return [
                    'success' => false,
                    'message' => 'RR Number already exists'
                ];
            }
            
            // Prepare data for insertion
            $reportData = [
                'production_date' => $data['production_date'],
                'smr_rr_number' => $data['smr_rr_number'],
                'supplier_id' => $data['supplier_id'],
                'product_id' => $data['product_id'] ?? null,
                'qty_processed_less_rip' => $data['qty_processed_less_rip'],
                'natural_ripe_qty' => $data['natural_ripe_qty'] ?? 0,
                'bip_qty' => $data['bip_qty'] ?? 0,
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            // Create the record
            $reportId = $this->create($reportData);
            
            // Log the creation
            $this->auditService->logCreate(
                $data['created_by'],
                'smr_reports',
                $reportId,
                $reportData
            );
            
            // Get the complete report (with calculated fields)
            $report = $this->getReportById($reportId);
            
            return [
                'success' => true,
                'message' => 'SMR Report created successfully',
                'report_id' => $reportId,
                'report' => $report
            ];
            
        } catch (Exception $e) {
            error_log("SMR Report creation failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create SMR report'
            ];
        }
    }
    
    /**
     * Update SMR report
     */
    public function updateReport($reportId, $data, $userId) {
        try {
            // Check if report exists
            $existingReport = $this->getById($reportId);
            if (!$existingReport) {
                return [
                    'success' => false,
                    'message' => 'Report not found'
                ];
            }
            
            // Validate update data
            if (!$this->validateReportData($data, $reportId)) {
                return [
                    'success' => false,
                    'errors' => $this->validationService->getErrors()
                ];
            }
            
            // Check for duplicate RR number (exclude current report)
            if ($this->isDuplicateRRNumber($data['smr_rr_number'], $reportId)) {
                return [
                    'success' => false,
                    'message' => 'RR Number already exists'
                ];
            }
            
            // Prepare update data
            $updateData = [
                'production_date' => $data['production_date'],
                'smr_rr_number' => $data['smr_rr_number'],
                'supplier_id' => $data['supplier_id'],
                'product_id' => $data['product_id'] ?? null,
                'qty_processed_less_rip' => $data['qty_processed_less_rip'],
                'natural_ripe_qty' => $data['natural_ripe_qty'] ?? 0,
                'bip_qty' => $data['bip_qty'] ?? 0,
                'remarks' => $data['remarks'] ?? '',
                'updated_by' => $userId
            ];
            
            // Update the record
            $this->update($reportId, $updateData);
            
            // Log the update
            $this->auditService->logUpdate(
                $userId,
                'smr_reports',
                $reportId,
                $existingReport,
                $updateData
            );
            
            // Get updated report
            $updatedReport = $this->getReportById($reportId);
            
            return [
                'success' => true,
                'message' => 'SMR Report updated successfully',
                'report' => $updatedReport
            ];
            
        } catch (Exception $e) {
            error_log("SMR Report update failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update SMR report'
            ];
        }
    }
    
    /**
     * Delete SMR report (soft delete)
     */
    public function deleteReport($reportId, $userId) {
        try {
            // Get existing report for audit
            $existingReport = $this->getById($reportId);
            if (!$existingReport) {
                return [
                    'success' => false,
                    'message' => 'Report not found'
                ];
            }
            
            // Soft delete
            $this->delete($reportId);
            
            // Log the deletion
            $this->auditService->logDelete(
                $userId,
                'smr_reports',
                $reportId,
                $existingReport
            );
            
            return [
                'success' => true,
                'message' => 'SMR Report deleted successfully'
            ];
            
        } catch (Exception $e) {
            error_log("SMR Report deletion failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to delete SMR report'
            ];
        }
    }
    
    /**
     * Get report with supplier details
     */
    public function getReportById($reportId) {
        $sql = "SELECT smr.*, 
                       s.supplier_name, 
                       s.supplier_code,
                       p.product_name,
                       p.product_code
                FROM {$this->table} smr
                LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
                LEFT JOIN products p ON smr.product_id = p.product_id
                WHERE smr.smr_id = ? AND smr.deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$reportId]);
    }
    
    /**
     * Get reports with advanced filters
     */
    public function getReportsWithDetails($filters = [], $page = 1, $limit = 20) {
        $conditions = ["smr.deleted_at IS NULL"];
        $params = [];
        
        // Date range filter
        if (isset($filters['date_from'])) {
            $conditions[] = "smr.production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "smr.production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        // Supplier filter
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "smr.supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        // Product filter
        if (isset($filters['product_id']) && $filters['product_id'] !== '') {
            $conditions[] = "smr.product_id = ?";
            $params[] = $filters['product_id'];
        }
        
        // RR Number search
        if (isset($filters['rr_number']) && $filters['rr_number'] !== '') {
            $conditions[] = "smr.smr_rr_number LIKE ?";
            $params[] = '%' . $filters['rr_number'] . '%';
        }
        
        // Recovery percentage range
        if (isset($filters['recovery_min'])) {
            $conditions[] = "smr.percentage_recovery >= ?";
            $params[] = $filters['recovery_min'];
        }
        
        if (isset($filters['recovery_max'])) {
            $conditions[] = "smr.percentage_recovery <= ?";
            $params[] = $filters['recovery_max'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT smr.*, 
                       s.supplier_name, 
                       s.supplier_code,
                       p.product_name,
                       p.product_code,
                       u.username as created_by_name
                FROM {$this->table} smr
                LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
                LEFT JOIN products p ON smr.product_id = p.product_id
                LEFT JOIN users u ON smr.created_by = u.user_id
                WHERE $whereClause
                ORDER BY smr.production_date DESC, smr.created_at DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get reports count with filters
     */
    public function getReportsCount($filters = []) {
        $conditions = ["deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE $whereClause";
        $result = $this->db->fetch($sql, $params);
        
        return $result['total'] ?? 0;
    }
    
    /**
     * Calculate recovery percentage manually
     * (Also stored in DB as calculated field)
     */
    public function calculateRecoveryPercentage($qtyProcessed, $naturalRipe, $bip) {
        if ($qtyProcessed <= 0) {
            return 0;
        }
        
        $recovery = (($qtyProcessed - $naturalRipe - $bip) / $qtyProcessed) * 100;
        return round($recovery, 2);
    }
    
    /**
     * Get SMR summary statistics
     */
    public function getSummary($filters = []) {
        $conditions = ["deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT 
                    COUNT(*) as total_reports,
                    SUM(qty_processed_less_rip) as total_processed,
                    SUM(natural_ripe_qty) as total_natural_ripe,
                    SUM(bip_qty) as total_bip,
                    AVG(percentage_recovery) as avg_recovery,
                    MAX(percentage_recovery) as max_recovery,
                    MIN(percentage_recovery) as min_recovery
                FROM {$this->table}
                WHERE $whereClause";
        
        return $this->db->fetch($sql, $params);
    }
    
    /**
     * Get reports by supplier
     */
    public function getBySupplier($supplierId, $dateFrom = null, $dateTo = null) {
        $conditions = ["smr.supplier_id = ?", "smr.deleted_at IS NULL"];
        $params = [$supplierId];
        
        if ($dateFrom) {
            $conditions[] = "smr.production_date >= ?";
            $params[] = $dateFrom;
        }
        
        if ($dateTo) {
            $conditions[] = "smr.production_date <= ?";
            $params[] = $dateTo;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT smr.*, 
                       s.supplier_name,
                       p.product_name
                FROM {$this->table} smr
                LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
                LEFT JOIN products p ON smr.product_id = p.product_id
                WHERE $whereClause
                ORDER BY smr.production_date DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Validate report data
     */
    private function validateReportData($data, $reportId = null) {
        // Production date is required and must be valid
        $this->validationService->validateRequired(
            $data['production_date'] ?? '', 
            'Production Date'
        );
        
        if (isset($data['production_date'])) {
            $this->validationService->validateDate(
                $data['production_date'], 
                'Production Date'
            );
        }
        
        // RR Number is required
        $this->validationService->validateRequired(
            $data['smr_rr_number'] ?? '', 
            'RR Number'
        );
        
        // Supplier is required
        $this->validationService->validateRequired(
            $data['supplier_id'] ?? '', 
            'Supplier'
        );
        
        // Quantity processed is required and must be positive
        $this->validationService->validateRequired(
            $data['qty_processed_less_rip'] ?? '', 
            'Quantity Processed'
        );
        
        if (isset($data['qty_processed_less_rip'])) {
            $this->validationService->validatePositiveNumber(
                $data['qty_processed_less_rip'], 
                'Quantity Processed',
                false // Don't allow zero
            );
        }
        
        // Natural ripe must be positive if provided
        if (isset($data['natural_ripe_qty']) && $data['natural_ripe_qty'] !== '') {
            $this->validationService->validatePositiveNumber(
                $data['natural_ripe_qty'], 
                'Natural Ripe Quantity'
            );
        }
        
        // BIP must be positive if provided
        if (isset($data['bip_qty']) && $data['bip_qty'] !== '') {
            $this->validationService->validatePositiveNumber(
                $data['bip_qty'], 
                'BIP Quantity'
            );
        }
        
        return $this->validationService->isValid();
    }
    
    /**
     * Check for duplicate RR number
     */
    private function isDuplicateRRNumber($rrNumber, $excludeId = null) {
        return $this->exists('smr_rr_number', $rrNumber, $excludeId);
    }
    
    /**
     * Get recent reports
     */
    public function getRecentReports($limit = 10) {
        $sql = "SELECT smr.*, 
                       s.supplier_name,
                       p.product_name
                FROM {$this->table} smr
                LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
                LEFT JOIN products p ON smr.product_id = p.product_id
                WHERE smr.deleted_at IS NULL
                ORDER BY smr.created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Export data for reporting
     */
    public function getExportData($filters = []) {
        $conditions = ["smr.deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "smr.production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "smr.production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "smr.supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT 
                    smr.production_date,
                    smr.smr_rr_number,
                    s.supplier_name,
                    s.supplier_code,
                    p.product_name,
                    smr.qty_processed_less_rip,
                    smr.natural_ripe_qty,
                    smr.bip_qty,
                    smr.percentage_recovery,
                    smr.remarks,
                    smr.created_at
                FROM {$this->table} smr
                LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
                LEFT JOIN products p ON smr.product_id = p.product_id
                WHERE $whereClause
                ORDER BY smr.production_date DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
}