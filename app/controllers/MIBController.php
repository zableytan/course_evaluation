<?php
/**
 * MIB Controller
 * Material Inventory Balance operations
 */

class MIBController {
    private $mibModel;
    private $authService;
    
    public function __construct() {
        $this->mibModel = new MIBReport();
        $this->authService = new AuthService();
    }
    
    /**
     * List MIB reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_MIB');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t')
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->mibModel->getReports($filters, $page);
        
        // Get current inventory
        $currentInventory = $this->mibModel->getCurrentInventory();
        
        // Get trend data
        $trendData = $this->mibModel->getInventoryTrend(30);
        
        $pageTitle = 'MIB Reports - Material Inventory';
        $currentPage = 'mib';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/mib/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create report form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_MIB');
        
        $pageTitle = 'Create MIB Report';
        $currentPage = 'mib';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/mib/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_MIB');
        
        $data = [
            'report_date' => $_POST['report_date'] ?? date('Y-m-d'),
            'green_cardava' => floatval($_POST['green_cardava'] ?? 0),
            'regular_rm' => floatval($_POST['regular_rm'] ?? 0),
            'class_b' => floatval($_POST['class_b'] ?? 0),
            'add_carry_over' => floatval($_POST['add_carry_over'] ?? 0),
            'less_ripe_processed' => floatval($_POST['less_ripe_processed'] ?? 0),
            'less_ripe_nat_2' => floatval($_POST['less_ripe_nat_2'] ?? 0),
            'forecast_next_day' => floatval($_POST['forecast_next_day'] ?? 0),
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->mibModel->createReport($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_MIB');
        
        $report = $this->mibModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/mib');
            exit();
        }
        
        $pageTitle = 'View MIB Report';
        $currentPage = 'mib';
        
        ob_start();
        require_once 'views/reports/mib/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
}