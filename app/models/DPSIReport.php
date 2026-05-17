<?php
/**
 * DPSI Report Model
 * Daily Production Summary & Inventory
 */

class DPSIReport extends BaseModel {
    protected $table = 'dpsi_reports';
    protected $primaryKey = 'dpsi_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create DPSI report
     */
    public function createReport($data) {
        try {
            $reportData = [
                'production_date' => $data['production_date'],
                'shift' => $data['shift'] ?? 'Day',
                'regular_rm_kg' => $data['regular_rm_kg'] ?? 0,
                'ripped_kg' => $data['ripped_kg'] ?? 0,
                'ribbon' => $data['ribbon'] ?? 0,
                'sauce' => $data['sauce'] ?? 0,
                'slice' => $data['slice'] ?? 0,
                'mat_btn' => $data['mat_btn'] ?? 0,
                'class_b' => $data['class_b'] ?? 0,
                'qa_qty' => $data['qa_qty'] ?? 0,
                'excess_new' => $data['excess_new'] ?? 0,
                'excess_old' => $data['excess_old'] ?? 0,
                'beginning_balance' => $data['beginning_balance'] ?? 0,
                'daily_receipts' => $data['daily_receipts'] ?? 0,
                'daily_outputs' => $data['daily_outputs'] ?? 0,
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'dpsi_reports',
                $reportId,
                $reportData
            );
            
            return [
                'success' => true,
                'message' => 'DPSI Report created successfully',
                'report_id' => $reportId
            ];
            
        } catch (Exception $e) {
            error_log("DPSI creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create DPSI report'];
        }
    }
    
    /**
     * Get report by ID
     */
    public function getReportById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE dpsi_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 20) {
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
        
        if (isset($filters['shift']) && $filters['shift'] !== '') {
            $conditions[] = "shift = ?";
            $params[] = $filters['shift'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT * FROM {$this->table}
                WHERE $whereClause
                ORDER BY production_date DESC, shift ASC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get daily summary
     */
    public function getDailySummary($date) {
        $sql = "SELECT 
                    production_date,
                    COUNT(*) as shifts_count,
                    SUM(regular_rm_kg) as total_regular_rm,
                    SUM(ripped_kg) as total_ripped,
                    SUM(total_rm) as total_rm,
                    SUM(total_output) as total_output,
                    MAX(ending_balance) as ending_balance
                FROM {$this->table}
                WHERE production_date = ? AND deleted_at IS NULL
                GROUP BY production_date";
        
        return $this->db->fetch($sql, [$date]);
    }
}