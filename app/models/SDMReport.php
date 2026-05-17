<?php
/**
 * SDM Report Model
 * Supplier Delivery Monitoring - Tracks delivery performance
 */

class SDMReport extends BaseModel {
    protected $table = 'sdm_reports';
    protected $primaryKey = 'sdm_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create SDM report
     */
    public function createReport($data) {
        try {
            $reportData = [
                'delivery_date' => $data['delivery_date'],
                'supplier_id' => $data['supplier_id'],
                'po_number' => $data['po_number'] ?? '',
                'expected_qty' => floatval($data['expected_qty'] ?? 0),
                'delivered_qty' => floatval($data['delivered_qty'] ?? 0),
                'delivery_status' => $data['delivery_status'] ?? 'ON_TIME',
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'sdm_reports',
                $reportId,
                $reportData
            );
            
            $report = $this->getById($reportId);
            
            return [
                'success' => true,
                'message' => 'SDM Report created successfully',
                'report_id' => $reportId,
                'variance' => $report['variance_qty'] ?? 0
            ];
            
        } catch (Exception $e) {
            error_log("SDM creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create SDM report'];
        }
    }
    
    /**
     * Get report with supplier details
     */
    public function getReportById($id) {
        $sql = "SELECT sdm.*, s.supplier_name, s.supplier_code
                FROM {$this->table} sdm
                LEFT JOIN suppliers s ON sdm.supplier_id = s.supplier_id
                WHERE sdm.sdm_id = ? AND sdm.deleted_at IS NULL";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 20) {
        $conditions = ["sdm.deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "sdm.delivery_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "sdm.delivery_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (isset($filters['supplier_id']) && $filters['supplier_id'] !== '') {
            $conditions[] = "sdm.supplier_id = ?";
            $params[] = $filters['supplier_id'];
        }
        
        if (isset($filters['status']) && $filters['status'] !== '') {
            $conditions[] = "sdm.delivery_status = ?";
            $params[] = $filters['status'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT sdm.*, s.supplier_name, s.supplier_code
                FROM {$this->table} sdm
                LEFT JOIN suppliers s ON sdm.supplier_id = s.supplier_id
                WHERE $whereClause
                ORDER BY sdm.delivery_date DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get supplier delivery performance
     */
    public function getSupplierPerformance($dateFrom, $dateTo) {
        $sql = "SELECT 
                    s.supplier_name,
                    COUNT(*) as total_deliveries,
                    SUM(CASE WHEN sdm.delivery_status = 'ON_TIME' THEN 1 ELSE 0 END) as on_time,
                    SUM(CASE WHEN sdm.delivery_status = 'LATE' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN sdm.delivery_status = 'PARTIAL' THEN 1 ELSE 0 END) as partial,
                    SUM(CASE WHEN sdm.delivery_status = 'CANCELLED' THEN 1 ELSE 0 END) as cancelled,
                    SUM(sdm.expected_qty) as total_expected,
                    SUM(sdm.delivered_qty) as total_delivered,
                    AVG(sdm.variance_qty) as avg_variance
                FROM {$this->table} sdm
                JOIN suppliers s ON sdm.supplier_id = s.supplier_id
                WHERE sdm.delivery_date BETWEEN ? AND ? AND sdm.deleted_at IS NULL
                GROUP BY s.supplier_id, s.supplier_name
                ORDER BY on_time DESC";
        
        return $this->db->fetchAll($sql, [$dateFrom, $dateTo]);
    }
}