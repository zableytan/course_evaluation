<?php
/**
 * MIB Report Model
 * Material Inventory Balance - Daily RM inventory tracking
 */

class MIBReport extends BaseModel {
    protected $table = 'mib_reports';
    protected $primaryKey = 'mib_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create MIB report
     */
    public function createReport($data) {
        try {
            $reportData = [
                'report_date' => $data['report_date'],
                'green_cardava' => floatval($data['green_cardava'] ?? 0),
                'regular_rm' => floatval($data['regular_rm'] ?? 0),
                'class_b' => floatval($data['class_b'] ?? 0),
                'add_carry_over' => floatval($data['add_carry_over'] ?? 0),
                'less_ripe_processed' => floatval($data['less_ripe_processed'] ?? 0),
                'less_ripe_nat_2' => floatval($data['less_ripe_nat_2'] ?? 0),
                'forecast_next_day' => floatval($data['forecast_next_day'] ?? 0),
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'mib_reports',
                $reportId,
                $reportData
            );
            
            $report = $this->getById($reportId);
            
            return [
                'success' => true,
                'message' => 'MIB Report created successfully',
                'report_id' => $reportId,
                'ending_balance' => $report['ending_balance'] ?? 0
            ];
            
        } catch (Exception $e) {
            error_log("MIB creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create MIB report'];
        }
    }
    
    /**
     * Get report by ID
     */
    public function getReportById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE mib_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 20) {
        $conditions = ["deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['date_from'])) {
            $conditions[] = "report_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "report_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT * FROM {$this->table}
                WHERE $whereClause
                ORDER BY report_date DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get current inventory status
     */
    public function getCurrentInventory() {
        $sql = "SELECT * FROM {$this->table}
                WHERE deleted_at IS NULL
                ORDER BY report_date DESC
                LIMIT 1";
        
        $latest = $this->db->fetch($sql);
        
        if ($latest) {
            return [
                'date' => $latest['report_date'],
                'total_received' => $latest['total_received'],
                'total_on_hand' => $latest['total_on_hand'],
                'total_consumed' => $latest['total_consumed'],
                'ending_balance' => $latest['ending_balance'],
                'forecast_next_day' => $latest['forecast_next_day']
            ];
        }
        
        return null;
    }
    
    /**
     * Get inventory trend
     */
    public function getInventoryTrend($days = 30) {
        $sql = "SELECT 
                    report_date,
                    total_received,
                    total_consumed,
                    ending_balance
                FROM {$this->table}
                WHERE report_date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                AND deleted_at IS NULL
                ORDER BY report_date ASC";
        
        return $this->db->fetchAll($sql, [$days]);
    }
}