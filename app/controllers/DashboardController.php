<?php
/**
 * Dashboard Controller
 * Displays KPI dashboard with production metrics
 */

class DashboardController {
    private $db;
    private $authService;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->authService = new AuthService();
    }
    
    /**
     * Main dashboard
     */
    public function index() {
        $this->authService->requireAuth();
        
        $pageTitle = 'Dashboard';
        $currentPage = 'dashboard';
        $csrfToken = $this->authService->getCSRFToken();
        
        // Get dashboard data
        $kpiData = $this->getKPIData();
        $recentReports = $this->getRecentReports();
        $supplierPerformance = $this->getSupplierPerformance();
        $productionTrend = $this->getProductionTrend();
        $recoveryDistribution = $this->getRecoveryDistribution();
        
        ob_start();
        require_once 'views/dashboard/index.php';
        $content = ob_get_clean();
        
        require_once 'views/layout/main.php';
    }
    
    /**
     * Get KPI data for dashboard cards
     */
    private function getKPIData() {
        $today = date('Y-m-d');
        $thisMonth = date('Y-m-01');
        $lastMonth = date('Y-m-01', strtotime('-1 month'));
        
        // Today's production
        $todayProduction = $this->db->fetch(
            "SELECT 
                COUNT(*) as total_reports,
                COALESCE(SUM(qty_processed_less_rip), 0) as total_processed,
                COALESCE(AVG(percentage_recovery), 0) as avg_recovery
             FROM smr_reports 
             WHERE production_date = ? AND deleted_at IS NULL",
            [$today]
        );
        
        // This month's production
        $monthProduction = $this->db->fetch(
            "SELECT 
                COUNT(*) as total_reports,
                COALESCE(SUM(qty_processed_less_rip), 0) as total_processed
             FROM smr_reports 
             WHERE production_date >= ? AND deleted_at IS NULL",
            [$thisMonth]
        );
        
        // Supplier count
        $supplierCount = $this->db->fetch(
            "SELECT COUNT(*) as total FROM suppliers WHERE status = 'ACTIVE' AND deleted_at IS NULL"
        );
        
        // Pending deliveries
        $pendingDeliveries = $this->db->fetch(
            "SELECT COUNT(*) as total FROM sdm_reports 
             WHERE delivery_status IN ('LATE', 'PARTIAL') AND deleted_at IS NULL"
        );
        
        // Average recovery this month
        $avgRecovery = $this->db->fetch(
            "SELECT COALESCE(AVG(percentage_recovery), 0) as avg_recovery
             FROM smr_reports 
             WHERE production_date >= ? AND deleted_at IS NULL",
            [$thisMonth]
        );
        
        // Best supplier this month
        $bestSupplier = $this->db->fetch(
            "SELECT s.supplier_name, AVG(smr.percentage_recovery) as avg_recovery
             FROM smr_reports smr
             JOIN suppliers s ON smr.supplier_id = s.supplier_id
             WHERE smr.production_date >= ? AND smr.deleted_at IS NULL
             GROUP BY s.supplier_id, s.supplier_name
             ORDER BY avg_recovery DESC
             LIMIT 1",
            [$thisMonth]
        );
        
        return [
            'today' => [
                'reports' => $todayProduction['total_reports'] ?? 0,
                'processed' => $todayProduction['total_processed'] ?? 0,
                'recovery' => round($todayProduction['avg_recovery'] ?? 0, 2)
            ],
            'month' => [
                'reports' => $monthProduction['total_reports'] ?? 0,
                'processed' => $monthProduction['total_processed'] ?? 0
            ],
            'suppliers' => $supplierCount['total'] ?? 0,
            'pending_deliveries' => $pendingDeliveries['total'] ?? 0,
            'avg_recovery' => round($avgRecovery['avg_recovery'] ?? 0, 2),
            'best_supplier' => $bestSupplier['supplier_name'] ?? 'N/A',
            'best_recovery' => round($bestSupplier['avg_recovery'] ?? 0, 2)
        ];
    }
    
    /**
     * Get recent reports for dashboard table
     */
    private function getRecentReports($limit = 10) {
        return $this->db->fetchAll(
            "SELECT 
                smr.smr_id,
                smr.production_date,
                smr.smr_rr_number,
                s.supplier_name,
                smr.qty_processed_less_rip,
                smr.percentage_recovery,
                u.username as created_by_name
             FROM smr_reports smr
             LEFT JOIN suppliers s ON smr.supplier_id = s.supplier_id
             LEFT JOIN users u ON smr.created_by = u.user_id
             WHERE smr.deleted_at IS NULL
             ORDER BY smr.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Get supplier performance for dashboard chart
     */
    private function getSupplierPerformance() {
        return $this->db->fetchAll(
            "SELECT 
                s.supplier_name,
                COUNT(smr.smr_id) as total_deliveries,
                COALESCE(SUM(smr.qty_processed_less_rip), 0) as total_kg,
                COALESCE(AVG(smr.percentage_recovery), 0) as avg_recovery
             FROM suppliers s
             LEFT JOIN smr_reports smr ON s.supplier_id = smr.supplier_id 
                AND smr.production_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                AND smr.deleted_at IS NULL
             WHERE s.status = 'ACTIVE' AND s.deleted_at IS NULL
             GROUP BY s.supplier_id, s.supplier_name
             HAVING total_deliveries > 0
             ORDER BY avg_recovery DESC
             LIMIT 10"
        );
    }
    
    /**
     * Get production trend for last 30 days
     */
    private function getProductionTrend() {
        return $this->db->fetchAll(
            "SELECT 
                production_date,
                COUNT(*) as report_count,
                COALESCE(SUM(qty_processed_less_rip), 0) as total_processed,
                COALESCE(AVG(percentage_recovery), 0) as avg_recovery
             FROM smr_reports
             WHERE production_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                AND deleted_at IS NULL
             GROUP BY production_date
             ORDER BY production_date ASC"
        );
    }
    
    /**
     * Get recovery rate distribution for pie chart
     */
    private function getRecoveryDistribution() {
        return $this->db->fetchAll(
            "SELECT 
                CASE 
                    WHEN percentage_recovery >= 90 THEN 'Excellent (90%+)'
                    WHEN percentage_recovery >= 80 THEN 'Good (80-89%)'
                    WHEN percentage_recovery >= 70 THEN 'Average (70-79%)'
                    WHEN percentage_recovery >= 60 THEN 'Below Average (60-69%)'
                    ELSE 'Poor (<60%)'
                END as category,
                COUNT(*) as count
             FROM smr_reports
             WHERE production_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                AND deleted_at IS NULL
             GROUP BY category
             ORDER BY MIN(percentage_recovery) DESC"
        );
    }
    
    /**
     * API: Get dashboard data as JSON
     */
    public function getDashboardData() {
        $this->authService->requireAuth();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => [
                'kpi' => $this->getKPIData(),
                'production_trend' => $this->getProductionTrend(),
                'supplier_performance' => $this->getSupplierPerformance(),
                'recovery_distribution' => $this->getRecoveryDistribution()
            ]
        ]);
        exit();
    }
}