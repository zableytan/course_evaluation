<?php
/**
 * MSR Report Model
 * Monthly Summary Report - Monthly production aggregates with cost analysis
 */

class MSRReport extends BaseModel {
    protected $table = 'msr_reports';
    protected $primaryKey = 'msr_id';
    
    private $auditService;
    
    public function __construct() {
        parent::__construct();
        $this->auditService = new AuditService();
    }
    
    /**
     * Create MSR report
     */
    public function createReport($data) {
        try {
            $reportData = [
                'report_month' => $data['report_month'],
                'mwb_produced_kg' => floatval($data['mwb_produced_kg'] ?? 0),
                'total_cost_php' => floatval($data['total_cost_php'] ?? 0),
                'consumption_firewood_kg' => floatval($data['consumption_firewood_kg'] ?? 0),
                'electricity_cost' => floatval($data['electricity_cost'] ?? 0),
                'labor_cost' => floatval($data['labor_cost'] ?? 0),
                'remarks' => $data['remarks'] ?? '',
                'created_by' => $data['created_by']
            ];
            
            $reportId = $this->create($reportData);
            
            $this->auditService->logCreate(
                $data['created_by'],
                'msr_reports',
                $reportId,
                $reportData
            );
            
            $report = $this->getById($reportId);
            
            return [
                'success' => true,
                'message' => 'MSR Report created successfully',
                'report_id' => $reportId,
                'cost_per_kg' => $report['cost_per_kg'] ?? 0,
                'firewood_per_kg' => $report['firewood_per_kg'] ?? 0
            ];
            
        } catch (Exception $e) {
            error_log("MSR creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create MSR report'];
        }
    }
    
    /**
     * Get report by ID
     */
    public function getReportById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE msr_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get reports with filters
     */
    public function getReports($filters = [], $page = 1, $limit = 12) {
        $conditions = ["deleted_at IS NULL"];
        $params = [];
        
        if (isset($filters['year'])) {
            $conditions[] = "YEAR(report_month) = ?";
            $params[] = $filters['year'];
        }
        
        if (isset($filters['month_from'])) {
            $conditions[] = "report_month >= ?";
            $params[] = $filters['month_from'] . '-01';
        }
        
        if (isset($filters['month_to'])) {
            $conditions[] = "report_month <= ?";
            $params[] = $filters['month_to'] . '-01';
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT * FROM {$this->table}
                WHERE $whereClause
                ORDER BY report_month DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get yearly summary
     */
    public function getYearlySummary($year) {
        $sql = "SELECT 
                    YEAR(report_month) as year,
                    COUNT(*) as months_reported,
                    SUM(mwb_produced_kg) as total_produced,
                    SUM(total_cost_php) as total_cost,
                    AVG(cost_per_kg) as avg_cost_per_kg,
                    SUM(consumption_firewood_kg) as total_firewood,
                    SUM(electricity_cost) as total_electricity,
                    SUM(labor_cost) as total_labor
                FROM {$this->table}
                WHERE YEAR(report_month) = ? AND deleted_at IS NULL
                GROUP BY YEAR(report_month)";
        
        return $this->db->fetch($sql, [$year]);
    }
    
    /**
     * Get month-over-month comparison
     */
    public function getMonthlyComparison($month1, $month2) {
        $sql = "SELECT 
                    report_month,
                    mwb_produced_kg,
                    total_cost_php,
                    cost_per_kg,
                    consumption_firewood_kg,
                    firewood_per_kg
                FROM {$this->table}
                WHERE report_month IN (?, ?) AND deleted_at IS NULL
                ORDER BY report_month";
        
        return $this->db->fetchAll($sql, [$month1 . '-01', $month2 . '-01']);
    }
    
    /**
     * Check if report exists for month
     */
    public function existsForMonth($month) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}
                WHERE report_month = ? AND deleted_at IS NULL";
        
        $result = $this->db->fetch($sql, [$month . '-01']);
        return ($result['total'] ?? 0) > 0;
    }
}