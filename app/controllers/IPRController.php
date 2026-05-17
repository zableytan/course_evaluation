<?php
/**
 * IPR Controller
 * Handles In-Process Reject report operations
 */

class IPRController {
    private $iprModel;
    private $authService;
    private $validationService;
    private $supplierModel;
    private $productModel;
    
    public function __construct() {
        $this->iprModel = new IPRReport();
        $this->authService = new AuthService();
        $this->validationService = new ValidationService();
        $this->supplierModel = new Supplier();
        $this->productModel = new Product();
    }
    
    /**
     * List IPR reports
     */
    public function index() {
        $this->authService->requirePermission('VIEW_IPR');
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'supplier_id' => $_GET['supplier_id'] ?? ''
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 20;
        
        $reports = $this->iprModel->getReportsWithDetails($filters, $page, $limit);
        $summary = $this->iprModel->getSummary($filters);
        $suppliers = $this->supplierModel->getActiveSuppliers();
        
        $pageTitle = 'IPR Reports - In-Process Rejects';
        $currentPage = 'ipr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/ipr/index.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->authService->requirePermission('CREATE_IPR');
        
        $suppliers = $this->supplierModel->getActiveSuppliers();
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Create IPR Report';
        $currentPage = 'ipr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/ipr/create.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Store new IPR report
     */
    public function store() {
        $this->authService->requirePermission('CREATE_IPR');
        
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'supplier_id' => $_POST['supplier_id'] ?? '',
            'product_id' => $_POST['product_id'] ?? null,
            'tibaginol_kg' => floatval($_POST['tibaginol_kg'] ?? 0),
            'bruises_kg' => floatval($_POST['bruises_kg'] ?? 0),
            'waste_kg' => floatval($_POST['waste_kg'] ?? 0),
            'piyasot_kg' => floatval($_POST['piyasot_kg'] ?? 0),
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        $result = $this->iprModel->createReport($data);
        
        if ($result['success']) {
            $this->sendJsonResponse(true, $result['message'], ['report_id' => $result['report_id']]);
        } else {
            $this->sendJsonResponse(false, $result['message'], ['errors' => $result['errors'] ?? []]);
        }
    }
    
    /**
     * View single report
     */
    public function view($id) {
        $this->authService->requirePermission('VIEW_IPR');
        
        $report = $this->iprModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/ipr');
            exit();
        }
        
        $pageTitle = 'View IPR Report';
        $currentPage = 'ipr';
        
        ob_start();
        require_once 'views/reports/ipr/view.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Edit report
     */
    public function edit($id) {
        $this->authService->requirePermission('EDIT_IPR');
        
        $report = $this->iprModel->getReportById($id);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/ipr');
            exit();
        }
        
        $suppliers = $this->supplierModel->getActiveSuppliers();
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Edit IPR Report';
        $currentPage = 'ipr';
        $csrfToken = $this->authService->getCSRFToken();
        
        ob_start();
        require_once 'views/reports/ipr/edit.php';
        $content = ob_get_clean();
        require_once 'views/layout/main.php';
    }
    
    /**
     * Update report
     */
    public function update($id) {
        $this->authService->requirePermission('EDIT_IPR');
        
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'supplier_id' => $_POST['supplier_id'] ?? '',
            'product_id' => $_POST['product_id'] ?? null,
            'tibaginol_kg' => floatval($_POST['tibaginol_kg'] ?? 0),
            'bruises_kg' => floatval($_POST['bruises_kg'] ?? 0),
            'waste_kg' => floatval($_POST['waste_kg'] ?? 0),
            'piyasot_kg' => floatval($_POST['piyasot_kg'] ?? 0),
            'remarks' => $_POST['remarks'] ?? ''
        ];
        
        // Update logic similar to SMR
        $this->iprModel->update($id, $data);
        $this->sendJsonResponse(true, 'Report updated successfully');
    }
    
    /**
     * Delete report
     */
    public function delete($id) {
        $this->authService->requirePermission('DELETE_IPR');
        
        $this->iprModel->delete($id);
        $this->sendJsonResponse(true, 'Report deleted successfully');
    }
    
    /**
     * Export reports
     */
    public function export() {
        $this->authService->requirePermission('EXPORT_SMR');
        
        $format = $_GET['format'] ?? 'excel';
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t')
        ];
        
        $reports = $this->iprModel->getReportsWithDetails($filters, 1, 1000);
        
        $exportService = new ExportService();
        $exportService->exportIPRReport($reports, $format);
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