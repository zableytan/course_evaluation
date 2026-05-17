<?php
/**
 * SDM Controller
 * Supplier Delivery Monitoring operations
 */

class SDMController {
    private $sdmModel;
    private $authService;
    private $supplierModel;
    
    public function __construct() {
        $this->sdmModel = new SDMReport();
        $this->authService = new AuthService();
        $this->supplierModel = new Supplier();
    }
    
    /**
     * List SDM reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_SDM');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'status' => $_GET['status'] ?? ''
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->sdmModel->getReports($filters, $page);
        $suppliers = $this->supplierModel->getActiveSuppliers();
        
        // Get performance summary
        $performance = $this->sdmModel->getSupplierPerformance($filters['date_from'], $filters['date_to']);
        
        $pageTitle = 'SDM Reports - Supplier Delivery';
        $currentPage = 'sdm';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/sdm/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create report form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_SDM');
        
        $suppliers = $this->supplierModel->getActiveSuppliers();
        
        $pageTitle = 'Create SDM Report';
        $currentPage = 'sdm';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/sdm/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_SDM');
        
        $data = [
            'delivery_date' => $_POST['delivery_date'] ?? date('Y-m-d'),
            'supplier_id' => $_POST['supplier_id'] ?? '',
            'po_number' => $_POST['po_number'] ?? '',
            'expected_qty' => floatval($_POST['expected_qty'] ?? 0),
            'delivered_qty' => floatval($_POST['delivered_qty'] ?? 0),
            'delivery_status' => $_POST['delivery_status'] ?? 'ON_TIME',
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->sdmModel->createReport($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_SDM');
        
        $report = $this->sdmModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/sdm');
            exit();
        }
        
        $pageTitle = 'View SDM Report';
        $currentPage = 'sdm';
        
        ob_start();
        require_once 'views/reports/sdm/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
}