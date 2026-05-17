<?php
/**
 * DPSI Controller
 * Daily Production Summary & Inventory
 */

class DPSIController {
    private $dpsiModel;
    private $authService;
    
    public function __construct() {
        $this->dpsiModel = new DPSIReport();
        $this->authService = new AuthService();
    }
    
    /**
     * List DPSI reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_DPSI');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'shift' => $_GET['shift'] ?? ''
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->dpsiModel->getReports($filters, $page);
        
        $pageTitle = 'DPSI Reports - Daily Production Summary';
        $currentPage = 'dpsi';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dpsi/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_DPSI');
        
        $pageTitle = 'Create DPSI Report';
        $currentPage = 'dpsi';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dpsi/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_DPSI');
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'shift' => $_POST['shift'] ?? 'Day',
            'regular_rm_kg' => floatval($_POST['regular_rm_kg'] ?? 0),
            'ripped_kg' => floatval($_POST['ripped_kg'] ?? 0),
            'ribbon' => floatval($_POST['ribbon'] ?? 0),
            'sauce' => floatval($_POST['sauce'] ?? 0),
            'slice' => floatval($_POST['slice'] ?? 0),
            'mat_btn' => floatval($_POST['mat_btn'] ?? 0),
            'class_b' => floatval($_POST['class_b'] ?? 0),
            'qa_qty' => floatval($_POST['qa_qty'] ?? 0),
            'excess_new' => floatval($_POST['excess_new'] ?? 0),
            'excess_old' => floatval($_POST['excess_old'] ?? 0),
            'beginning_balance' => floatval($_POST['beginning_balance'] ?? 0),
            'daily_receipts' => floatval($_POST['daily_receipts'] ?? 0),
            'daily_outputs' => floatval($_POST['daily_outputs'] ?? 0),
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->dpsiModel->createReport($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_DPSI');
        
        $report = $this->dpsiModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/dpsi');
            exit();
        }
        
        $pageTitle = 'View DPSI Report';
        $currentPage = 'dpsi';
        
        ob_start();
        require_once 'views/reports/dpsi/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
}