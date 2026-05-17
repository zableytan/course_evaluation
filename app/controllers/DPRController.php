<?php
/**
 * DPR Controller
 * Daily Production Report operations
 */

class DPRController {
    private $dprModel;
    private $authService;
    private $productModel;
    
    public function __construct() {
        $this->dprModel = new DPRReport();
        $this->authService = new AuthService();
        $this->productModel = new Product();
    }
    
    /**
     * List DPR reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_DPR');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'product_id' => $_GET['product_id'] ?? '',
            'shift' => $_GET['shift'] ?? ''
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $reports = $this->dprModel->getReports($filters, $page);
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'DPR Reports - Daily Production';
        $currentPage = 'dpr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dpr/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Create report form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_DPR');
        
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Create DPR Report';
        $currentPage = 'dpr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dpr/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_DPR');
        
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'shift' => $_POST['shift'] ?? 'Day',
            'product_id' => $_POST['product_id'] ?? null,
            'pieces' => $_POST['pieces'] ?? 0,
            'cases' => $_POST['cases'] ?? 0,
            'rejections' => $_POST['rejections'] ?? 0,
            'total_kg' => $_POST['total_kg'] ?? 0,
            'production_line' => $_POST['production_line'] ?? '',
            'operator_name' => $_POST['operator_name'] ?? '',
            'start_time' => $_POST['start_time'] ?? null,
            'end_time' => $_POST['end_time'] ?? null,
            'downtime_minutes' => $_POST['downtime_minutes'] ?? 0,
            'efficiency_rate' => $_POST['efficiency_rate'] ?? 0,
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->dprModel->createReport($data);
        
        if ($result['success']) {
            $this->sendJsonResponse(true, $result['message'], ['report_id' => $result['report_id']]);
        } else {
            $this->sendJsonResponse(false, $result['message']);
        }
    }
    
    /**
     * View report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_DPR');
        
        $report = $this->dprModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/dpr');
            exit();
        }
        
        $pageTitle = 'View DPR Report';
        $currentPage = 'dpr';
        
        ob_start();
        require_once 'views/reports/dpr/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Edit report
     */
    public function edit($id) {
        $this->authService->requirePermission('EDIT_DPR');
        
        $report = $this->dprModel->getReportById($id);
        $products = $this->productModel->getActiveProducts();
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/dpr');
            exit();
        }
        
        $pageTitle = 'Edit DPR Report';
        $currentPage = 'dpr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/dpr/edit.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Update report
     */
    public function update($id) {
        $this->authService->requirePermission('EDIT_DPR');
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'shift' => $_POST['shift'] ?? 'Day',
            'product_id' => $_POST['product_id'] ?? null,
            'pieces' => $_POST['pieces'] ?? 0,
            'cases' => $_POST['cases'] ?? 0,
            'rejections' => $_POST['rejections'] ?? 0,
            'total_kg' => $_POST['total_kg'] ?? 0,
            'production_line' => $_POST['production_line'] ?? '',
            'operator_name' => $_POST['operator_name'] ?? '',
            'start_time' => $_POST['start_time'] ?? null,
            'end_time' => $_POST['end_time'] ?? null,
            'downtime_minutes' => $_POST['downtime_minutes'] ?? 0,
            'efficiency_rate' => $_POST['efficiency_rate'] ?? 0,
            'remarks' => $_POST['remarks'] ?? '',
            'updated_by' => $this->authService->getCurrentUserId()
        ];
        
        $this->dprModel->update($id, $data);
        $this->sendJsonResponse(true, 'Report updated successfully');
    }
    
    /**
     * Delete report
     */
    public function delete($id) {
        $this->authService->requirePermission('DELETE_DPR');
        
        $this->dprModel->delete($id);
        $this->sendJsonResponse(true, 'Report deleted successfully');
    }
    
    private function sendJsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit();
    }
}