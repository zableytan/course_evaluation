<?php
/**
 * DPR Report Model
 * Daily Production Report - Tracks pieces, cases, and rejections
 */

class DPRReport extends BaseModel {
    protected $table = 'dpr_reports';
    protected $primaryKey = 'dpr_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create DPR report
     */
    public function createReport($data) {
        try {
            $reportData = [
                'production_date' => $data['production_date'],
                'shift' => $data['shift'] ?? 'Day',
                'product_id' => $data['product_id'] ?? null,
                'pieces' => intval($data['pieces'] ?? 0),
                'cases' => floatval($data['cases'] ?? 0),
                'rejections' => floatval($data['rejections'] ?? 0),
                'total_kg' => floatval($data['total_kg'] ?? 0),
                'production_line' => $data['production_line'] ?? '',
                'operator_name' => $data['operator_name'] ?? '',
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'downtime_minutes' => intval($data['downtime_minutes'] ?? 0),
                'efficiency_rate' => floatval($data['efficiency_rate'] ?? 0),
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'dpr_reports',
                $reportId,
                $reportData
            );
            
            return [
                'success' => true,
                'message' => 'DPR Report created successfully',
                'report_id' => $reportId
            ];
            
        } catch (Exception $e) {
            error_log("DPR creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create DPR report'];
        }
    }
    
    /**
     * Get report with details
     */
    public function getReportById($id) {
        $sql = "SELECT dpr.*, p.product_name, p.product_code
                FROM {$this->table} dpr
                LEFT JOIN products p ON dpr.product_id = p.product_id
                WHERE dpr.dpr_id = ? AND dpr.deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 20) {
        $conditions = ["dpr.deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "dpr.production_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "dpr.production_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['product_id']) && $filters['product_id'] !== '') {
            $conditions[] = "dpr.product_id = ?";
            $params[] = $filters['product_id'];
        }
        
        if (isset($filters['shift']) && $filters['shift'] !== '') {
            $conditions[] = "dpr.shift = ?";
            $params[] = $filters['shift'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT dpr.*, p.product_name, p.product_code
                FROM {$this->table} dpr
                LEFT JOIN products p ON dpr.product_id = p.product_id
                WHERE $whereClause
                ORDER BY dpr.production_date DESC, dpr.shift ASC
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
                    COUNT(*) as shift_count,
                    SUM(pieces) as total_pieces,
                    SUM(cases) as total_cases,
                    SUM(rejections) as total_rejections,
                    SUM(total_kg) as total_kg,
                    SUM(downtime_minutes) as total_downtime,
                    AVG(efficiency_rate) as avg_efficiency
                FROM {$this->table}
                WHERE production_date = ? AND deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$date]);
    }
    
    /**
     * Get production by product
     */
    public function getProductionByProduct($dateFrom, $dateTo) {
        $sql = "SELECT 
                    p.product_name,
                    COUNT(dpr.dpr_id) as report_count,
                    SUM(dpr.pieces) as total_pieces,
                    SUM(dpr.cases) as total_cases,
                    SUM(dpr.total_kg) as total_kg,
                    AVG(dpr.efficiency_rate) as avg_efficiency
                FROM {$this->table} dpr
                JOIN products p ON dpr.product_id = p.product_id
                WHERE dpr.production_date BETWEEN ? AND ? 
                AND dpr.deleted_at IS NULL
                GROUP BY p.product_id, p.product_name
                ORDER BY total_kg DESC";
        
        return $this->db->fetchAll($sql, [$dateFrom, $dateTo]);
    }
}