<?php
/**
 * IPR Report Model
 * In-Process Reject Report - Tracks rejection quantities
 */

class IPRReport extends BaseModel {
    protected $table = 'ipr_reports';
    protected $primaryKey = 'ipr_id';
    
    private $validationService;
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->validationService = new ValidationService();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create IPR report
     */
    public function createReport($data) {
        try {
            // Validate
            if (!$this->validationService->validateIPRData($data)) {
                return [
                    'success' => false,
                    'errors' => $this->validationService->getErrors()
                ];
            }
            
            $reportData = [
                'production_date' => $data['production_date'],
                'supplier_id' => $data['supplier_id'],
                'product_id' => $data['product_id'] ?? null,
                'tibaginol_kg' => $data['tibaginol_kg'] ?? 0,
                'bruises_kg' => $data['bruises_kg'] ?? 0,
                'waste_kg' => $data['waste_kg'] ?? 0,
                'piyasot_kg' => $data['piyasot_kg'] ?? 0,
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            // Audit log
            $this->auditService->logCreate(
                $data['created_by'],
                'ipr_reports',
                $reportId,
                $reportData
            );
            
            return [
                'success' => true,
                'message' => 'IPR Report created successfully',
                'report_id' => $reportId
            ];
            
        } catch (Exception $e) {
            error_log("IPR creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create IPR report'];
        }
    }
    
    /**
     * Get report with details
     */
    public function getReportById($id) {
        $sql = "SELECT ipr.*, 
                       s.supplier_name, s.supplier_code,
                       p.product_name
                FROM {$this->table} ipr
                LEFT JOIN suppliers s ON ipr.supplier_id = s.supplier_id
                LEFT JOIN products p ON ipr.product_id = p.product_id
                WHERE ipr.ipr_id = ? AND ipr.deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReportsWithDetails($filters = [], $page = 1, $limit = 20) {
        $conditions = ["ipr.deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "ipr.production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "ipr.production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "ipr.supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT ipr.*, 
                       s.supplier_name, s.supplier_code,
                       p.product_name
                FROM {$this->table} ipr
                LEFT JOIN suppliers s ON ipr.supplier_id = s.supplier_id
                LEFT JOIN products p ON ipr.product_id = p.product_id
                WHERE $whereClause
                ORDER BY ipr.production_date DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get summary statistics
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
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT 
                    COUNT(*) as total_reports,
                    SUM(tibaginol_kg) as total_tibaginol,
                    SUM(bruises_kg) as total_bruises,
                    SUM(waste_kg) as total_waste,
                    SUM(piyasot_kg) as total_piyasot,
                    SUM(total_rejection) as total_rejection,
                    SUM(overall_total) as overall_total
                FROM {$this->table}
                WHERE $whereClause";
        
        return $this->db->fetch($sql, $params);
    }
}