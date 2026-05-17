<?php
/**
 * DPRR Controller
 * Piece Rate Report operations
 */

class DPRRController {
    private $dprrModel;
    private $authService;
    private $productModel;
    
    public function __construct() {
        $this->dprrModel = new DPRRReport();
        $this->authService = new AuthService();
        $this->productModel = new Product();
    }
    
    /**
     * List DPRR reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_DPRR');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'worker_name' => $_GET['worker_name'] ?? ''
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->dprrModel->getReports($filters, $page);
        
        // Get worker summary
        $workerSummary = $this->dprrModel->getWorkerSummary($filters['date_from'], $filters['date_to']);
        
        $pageTitle = 'DPRR Reports - Piece Rate';
        $currentPage = 'dprr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dprr/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create report form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_DPRR');
        
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Create DPRR Report';
        $currentPage = 'dprr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dprr/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_DPRR');
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'worker_name' => $_POST['worker_name'] ?? '',
            'product_id' => $_POST['product_id'] ?? null,
            'cases' => $_POST['cases'] ?? 0,
            'case_price' => $_POST['case_price'] ?? 0,
            'scess_packing' => $_POST['scess_packing'] ?? 0,
            'qa_rejection' => $_POST['qa_rejection'] ?? 0,
            'old_packs' => $_POST['old_packs'] ?? 0,
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->dprrModel->createReport($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_DPRR');
        
        $report = $this->dprrModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/dprr');
            exit();
        }
        
        $pageTitle = 'View DPRR Report';
        $currentPage = 'dprr';
        
        ob_start();
        require_once 'views/reports/dprr/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
}