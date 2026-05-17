<?php
/**
 * DPRR Report Model
 * Daily Piece Rate Report - Tracks worker compensation
 */

class DPRRReport extends BaseModel {
    protected $table = 'dprr_reports';
    protected $primaryKey = 'dprr_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create DPRR report with compensation calculation
     */
    public function createReport($data) {
        try {
            $reportData = [
                'production_date' => $data['production_date'],
                'worker_name' => $data['worker_name'],
                'product_id' => $data['product_id'] ?? null,
                'cases' => floatval($data['cases'] ?? 0),
                'case_price' => floatval($data['case_price'] ?? 0),
                'scess_packing' => floatval($data['scess_packing'] ?? 0),
                'qa_rejection' => floatval($data['qa_rejection'] ?? 0),
                'old_packs' => floatval($data['old_packs'] ?? 0),
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'dprr_reports',
                $reportId,
                $reportData
            );
            
            // Get calculated total
            $report = $this->getById($reportId);
            
            return [
                'success' => true,
                'message' => 'DPRR Report created successfully',
                'report_id' => $reportId,
                'total_compensation' => $report['total_compensation'] ?? 0
            ];
            
        } catch (Exception $e) {
            error_log("DPRR creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create DPRR report'];
        }
    }
    
    /**
     * Get report with details
     */
    public function getReportById($id) {
        $sql = "SELECT dprr.*, p.product_name
                FROM {$this->table} dprr
                LEFT JOIN products p ON dprr.product_id = p.product_id
                WHERE dprr.dprr_id = ? AND dprr.deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 20) {
        $conditions = ["dprr.deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "dprr.production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "dprr.production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['worker_name']) && $filters['worker_name'] !== '') {
            $conditions[] = "dprr.worker_name LIKE ?";
            $params[] = '%' . $filters['worker_name'] . '%';
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT dprr.*, p.product_name
                FROM {$this->table} dprr
                LEFT JOIN products p ON dprr.product_id = p.product_id
                WHERE $whereClause
                ORDER BY dprr.production_date DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get worker summary
     */
    public function getWorkerSummary($dateFrom, $dateTo) {
        $sql = "SELECT 
                    worker_name,
                    COUNT(*) as work_days,
                    SUM(cases) as total_cases,
                    SUM(total_compensation) as total_compensation,
                    AVG(total_compensation) as avg_daily_pay
                FROM {$this->table}
                WHERE production_date BETWEEN ? AND ? 
                AND deleted_at IS NULL
                GROUP BY worker_name
                ORDER BY total_compensation DESC";
        
        return $this->db->fetchAll($sql, [$dateFrom, $dateTo]);
    }
    
    /**
     * Calculate compensation manually
     */
    public function calculateCompensation($cases, $casePrice, $scessPacking, $qaRejection, $oldPacks) {
        return ($cases * $casePrice) + $scessPacking - $qaRejection + $oldPacks;
    }
}