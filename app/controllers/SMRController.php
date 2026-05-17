<?php
/**
 * SMR Controller
 * Handles all SMR report operations
 */

class SMRController {
    private $smrModel;
    private $authService;
    private $validationService;
    private $supplierModel;
    private $productModel;
    
    public function __construct() {
        $this->smrModel = new SMRReport();
        $this->authService = new AuthService();
        $this->validationService = new ValidationService();
        $this->supplierModel = new Supplier(); // We'll create this later
        $this->productModel = new Product();   // We'll create this later
    }
    
    /**
     * List SMR reports (with filtering)
     */
    public function index() {
        // Check permission
        $this->authService->requirePermission('VIEW_SMR');
        
        // Get filter parameters
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'product_id' => $_GET['product_id'] ?? '',
            'rr_number' => $_GET['rr_number'] ?? ''
        ];
        
        // Pagination
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 20;
        
        // Get reports
        $reports = $this->smrModel->getReportsWithDetails($filters, $page, $limit);
        $totalReports = $this->smrModel->getReportsCount($filters);
        $totalPages = ceil($totalReports / $limit);
        
        // Get summary statistics
        $summary = $this->smrModel->getSummary($filters);
        
        // Get suppliers for filter dropdown
        $suppliers = $this->supplierModel->getActiveSuppliers();
        $products = $this->productModel->getActiveProducts();
        
        // Load view
        $pageTitle = 'SMR Reports - Supplier Monitoring';
        $csrfToken = $this->authService->getCSRFToken();
        
        require_once 'views/reports/smr/index.php';
    }
    
    /**
     * Show create form
     */
    public function create() {
        // Check permission
        $this->authService->requirePermission('CREATE_SMR');
        
        $suppliers = $this->supplierModel->getActiveSuppliers();
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Create SMR Report';
        $csrfToken = $this->authService->getCSRFToken();
        
        require_once 'views/reports/smr/create.php';
    }
    
    /**
     * Store new SMR report
     */
    public function store() {
        // Check permission
        $this->authService->requirePermission('CREATE_SMR');
        
        // Verify CSRF token
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        // Prepare data
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'smr_rr_number' => $_POST['smr_rr_number'] ?? '',
            'supplier_id' => $_POST['supplier_id'] ?? '',
            'product_id' => $_POST['product_id'] ?? null,
            'qty_processed_less_rip' => $_POST['qty_processed_less_rip'] ?? 0,
            'natural_ripe_qty' => $_POST['natural_ripe_qty'] ?? 0,
            'bip_qty' => $_POST['bip_qty'] ?? 0,
            'remarks' => $_POST['remarks'] ?? '',
            'created_by' => $this->authService->getCurrentUserId()
        ];
        
        // Create report
        $result = $this->smrModel->createReport($data);
        
        if ($result['success']) {
            $this->sendJsonResponse(true, $result['message'], [
                'report_id' => $result['report_id'],
                'report' => $result['report']
            ]);
        } else {
            $this->sendJsonResponse(false, $result['message'], [
                'errors' => $result['errors'] ?? []
            ]);
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($reportId) {
        // Check permission
        $this->authService->requirePermission('EDIT_SMR');
        
        // Get report
        $report = $this->smrModel->getReportById($reportId);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/smr');
            exit();
        }
        
        $suppliers = $this->supplierModel->getActiveSuppliers();
        $products = $this->productModel->getActiveProducts();
        
        $pageTitle = 'Edit SMR Report';
        $csrfToken = $this->authService->getCSRFToken();
        
        require_once 'views/reports/smr/edit.php';
    }
    
    /**
     * Update SMR report
     */
    public function update($reportId) {
        // Check permission
        $this->authService->requirePermission('EDIT_SMR');
        
        // Verify CSRF token
        if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->sendJsonResponse(false, 'Invalid security token');
            return;
        }
        
        // Prepare data
        $data = [
            'production_date' => $_POST['production_date'] ?? '',
            'smr_rr_number' => $_POST['smr_rr_number'] ?? '',
            'supplier_id' => $_POST['supplier_id'] ?? '',
            'product_id' => $_POST['product_id'] ?? null,
            'qty_processed_less_rip' => $_POST['qty_processed_less_rip'] ?? 0,
            'natural_ripe_qty' => $_POST['natural_ripe_qty'] ?? 0,
            'bip_qty' => $_POST['bip_qty'] ?? 0,
            'remarks' => $_POST['remarks'] ?? ''
        ];
        
        // Update report
        $result = $this->smrModel->updateReport(
            $reportId, 
            $data, 
            $this->authService->getCurrentUserId()
        );
        
        if ($result['success']) {
            $this->sendJsonResponse(true, $result['message'], [
                'report' => $result['report']
            ]);
        } else {
            $this->sendJsonResponse(false, $result['message'], [
                'errors' => $result['errors'] ?? []
            ]);
        }
    }
    
    /**
     * Delete SMR report
     */
    public function delete($reportId) {
        // Check permission
        $this->authService->requirePermission('DELETE_SMR');
        
        // Verify CSRF token for POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->authService->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $this->sendJsonResponse(false, 'Invalid security token');
                return;
            }
        }
        
        $result = $this->smrModel->deleteReport(
            $reportId, 
            $this->authService->getCurrentUserId()
        );
        
        $this->sendJsonResponse($result['success'], $result['message']);
    }
    
    /**
     * View single report
     */
    public function view($reportId) {
        // Check permission
        $this->authService->requirePermission('VIEW_SMR');
        
        $report = $this->smrModel->getReportById($reportId);
        
        if (!$report) {
            $_SESSION['error'] = 'Report not found';
            header('Location: /reports/smr');
            exit();
        }
        
        // Get audit history
        $auditService = new AuditService();
        $history = $auditService->getRecordHistory('smr_reports', $reportId);
        
        $pageTitle = 'View SMR Report';
        
        require_once 'views/reports/smr/view.php';
    }
    
    /**
     * Export SMR reports
     */
    public function export() {
        // Check permission
        $this->authService->requirePermission('EXPORT_SMR');
        
        $format = $_GET['format'] ?? 'excel';
        $filters = [
            'date_from' => $_GET['date_from'] ?? date('Y-m-01'),
            'date_to' => $_GET['date_to'] ?? date('Y-m-t'),
            'supplier_id' => $_GET['supplier_id'] ?? ''
        ];
        
        $reports = $this->smrModel->getExportData($filters);
        
        $exportService = new ExportService();
        
        switch ($format) {
            case 'excel':
                $exportService->exportToExcel($reports, 'SMR_Report');
                break;
            case 'pdf':
                $exportService->exportToPDF($reports, 'SMR_Report');
                break;
            case 'csv':
                $exportService->exportToCSV($reports, 'SMR_Report');
                break;
            default:
                $_SESSION['error'] = 'Invalid export format';
                header('Location: /reports/smr');
                exit();
        }
    }
    
    /**
     * Get supplier performance for SMR
     */
    public function supplierPerformance() {
        // Check permission
        $this->authService->requirePermission('VIEW_SMR');
        
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-t');
        
        $sql = "SELECT 
                    s.supplier_id,
                    s.supplier_name,
                    s.supplier_code,
                    COUNT(smr.smr_id) as total_deliveries,
                    SUM(smr.qty_processed_less_rip) as total_processed,
                    AVG(smr.percentage_recovery) as avg_recovery,
                    MAX(smr.percentage_recovery) as best_recovery,
                    MIN(smr.percentage_recovery) as worst_recovery
                FROM suppliers s
                LEFT JOIN smr_reports smr ON s.supplier_id = smr.supplier_id 
                    AND smr.production_date BETWEEN ? AND ?
                    AND smr.deleted_at IS NULL
                WHERE s.status = 'ACTIVE'
                GROUP BY s.supplier_id, s.supplier_name, s.supplier_code
                ORDER BY avg_recovery DESC";
        
        $db = Database::getInstance();
        $performance = $db->fetchAll($sql, [$dateFrom, $dateTo]);
        
        $this->sendJsonResponse(true, 'Performance data retrieved', $performance);
    }
    
    /**
     * Send JSON response
     */
    private function sendJsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        
        $response = [
            'success' => $success,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response);
        exit();
    }
}