<?php
/**
 * MSR Controller
 * Monthly Summary Report operations
 */

class MSRController {
    private $msrModel;
    private $authService;
    
    public function __construct() {
        $this->msrModel = new MSRReport();
        $this->authService = new AuthService();
    }
    
    /**
     * List MSR reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_MSR');
        
        $filters = [
            'year' => $_GET['year'] ?? date('Y'),
            'month_from' => $_GET['month_from'] ?? date('Y-01'),
            'month_to' => $_GET['month_to'] ?? date('Y-12')
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->msrModel->getReports($filters, $page);
        
        // Get yearly summary
        $yearlySummary = $this->msrModel->getYearlySummary($filters['year']);
        
        $pageTitle = 'MSR Reports - Monthly Summary';
        $currentPage = 'msr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/msr/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create report form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_MSR');
        
        $pageTitle = 'Create MSR Report';
        $currentPage = 'msr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/msr/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_MSR');
        
        $month = $_POST['report_month'] ?? date('Y-m');
        
        // Check duplicate
        if ($this->msrModel->existsForMonth($month)) {
            $this->sendJsonResponse(false, 'Report for this month already exists');
            return;
        }
        
        $data = [
            'report_month' => $month,
            'mwb_produced_kg' => floatval($_POST['mwb_produced_kg'] ?? 0),
            'total_cost_php' => floatval($_POST['total_cost_php'] ?? 0),
            'consumption_firewood_kg' => floatval($_POST['consumption_firewood_kg'] ?? 0),
            'electricity_cost' => floatval($_POST['electricity_cost'] ?? 0),
            'labor_cost' => floatval($_POST['labor_cost'] ?? 0),
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->msrModel->createReport($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_MSR');
        
        $report = $this->msrModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/msr');
            exit();
        }
        
        $pageTitle = 'View MSR Report';
        $currentPage = 'msr';
        
        ob_start();
        require_once 'views/reports/msr/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    private function sendJsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
        exit();
    }
}