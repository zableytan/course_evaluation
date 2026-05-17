<?php
/**
 * SMR API Controller
 * RESTful API endpoints for SMR reports
 */

class SMRAPIController {
    private $smrModel;
    private $authService;
    
    public function __construct() {
        $this->smrModel = new SMRReport();
        $this->authService = new AuthService();
    }
    
    /**
     * GET /api/v1/reports/smr
     * List all SMR reports
     */
    public function index() {
        // Verify authentication
        $userId = $this->authenticate();
        
        // Get query parameters
        $filters = [
            'date_from' => $_GET['date_from'] ?? null,
            'date_to' => $_GET['date_to'] ?? null,
            'supplier_id' => $_GET['supplier_id'] ?? null,
            'product_id' => $_GET['product_id'] ?? null,
            'rr_number' => $_GET['rr_number'] ?? null
        ];
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = min(100, intval($_GET['limit'] ?? 20));
        
        $reports = $this->smrModel->getReportsWithDetails($filters, $page, $limit);
        $total = $this->smrModel->getReportsCount($filters);
        
        $this->sendResponse(200, 'Success', [
            'reports' => $reports,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    /**
     * GET /api/v1/reports/smr/{id}
     * Get single SMR report
     */
    public function show($id) {
        $userId = $this->authenticate();
        
        $report = $this->smrModel->getReportById($id);
        
        if (!$report) {
            $this->sendResponse(404, 'Report not found');
        }
        
        $this->sendResponse(200, 'Success', ['report' => $report]);
    }
    
    /**
     * POST /api/v1/reports/smr
     * Create new SMR report
     */
    public function store() {
        $userId = $this->authenticate();
        
        // Check permission
        if (!$this->authService->hasPermission('CREATE_SMR')) {
            $this->sendResponse(403, 'Insufficient permissions');
        }
        
        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $this->sendResponse(400, 'Invalid JSON data');
        }
        
        // Prepare data
        $data = [
            'production_date' => $input['production_date'] ?? '',
            'smr_rr_number' => $input['smr_rr_number'] ?? '',
            'supplier_id' => $input['supplier_id'] ?? '',
            'product_id' => $input['product_id'] ?? null,
            'qty_processed_less_rip' => $input['qty_processed_less_rip'] ?? 0,
            'natural_ripe_qty' => $input['natural_ripe_qty'] ?? 0,
            'bip_qty' => $input['bip_qty'] ?? 0,
            'remarks' => $input['remarks'] ?? '',
            'created_by' => $userId
        ];
        
        $result = $this->smrModel->createReport($data);
        
        if ($result['success']) {
            $this->sendResponse(201, $result['message'], [
                'report' => $result['report']
            ]);
        } else {
            $this->sendResponse(422, $result['message'], [
                'errors' => $result['errors'] ?? []
            ]);
        }
    }
    
    /**
     * PUT /api/v1/reports/smr/{id}
     * Update SMR report
     */
    public function update($id) {
        $userId = $this->authenticate();
        
        // Check permission
        if (!$this->authService->hasPermission('EDIT_SMR')) {
            $this->sendResponse(403, 'Insufficient permissions');
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $this->sendResponse(400, 'Invalid JSON data');
        }
        
        $data = [
            'production_date' => $input['production_date'] ?? '',
            'smr_rr_number' => $input['smr_rr_number'] ?? '',
            'supplier_id' => $input['supplier_id'] ?? '',
            'product_id' => $input['product_id'] ?? null,
            'qty_processed_less_rip' => $input['qty_processed_less_rip'] ?? 0,
            'natural_ripe_qty' => $input['natural_ripe_qty'] ?? 0,
            'bip_qty' => $input['bip_qty'] ?? 0,
            'remarks' => $input['remarks'] ?? ''
        ];
        
        $result = $this->smrModel->updateReport($id, $data, $userId);
        
        if ($result['success']) {
            $this->sendResponse(200, $result['message'], [
                'report' => $result['report']
            ]);
        } else {
            $this->sendResponse(422, $result['message'], [
                'errors' => $result['errors'] ?? []
            ]);
        }
    }
    
    /**
     * DELETE /api/v1/reports/smr/{id}
     * Delete SMR report
     */
    public function destroy($id) {
        $userId = $this->authenticate();
        
        // Check permission
        if (!$this->authService->hasPermission('DELETE_SMR')) {
            $this->sendResponse(403, 'Insufficient permissions');
        }
        
        $result = $this->smrModel->deleteReport($id, $userId);
        
        if ($result['success']) {
            $this->sendResponse(200, $result['message']);
        } else {
            $this->sendResponse(404, $result['message']);
        }
    }
    
    /**
     * GET /api/v1/reports/smr/summary
     * Get SMR summary statistics
     */
    public function summary() {
        $userId = $this->authenticate();
        
        $filters = [
            'date_from' => $_GET['date_from'] ?? null,
            'date_to' => $_GET['date_to'] ?? null,
            'supplier_id' => $_GET['supplier_id'] ?? null
        ];
        
        $summary = $this->smrModel->getSummary($filters);
        
        $this->sendResponse(200, 'Success', ['summary' => $summary]);
    }
    
    /**
     * Authenticate API request
     */
    private function authenticate() {
        $headers = getallheaders();
        $token = $headers['Authorization'] ?? '';
        
        if (empty($token)) {
            $this->sendResponse(401, 'Authentication required');
        }
        
        // Remove "Bearer " prefix
        $token = str_replace('Bearer ', '', $token);
        
        // Verify token (implement JWT or session check)
        if (!$this->authService->isLoggedIn()) {
            $this->sendResponse(401, 'Invalid authentication token');
        }
        
        return $this->authService->getCurrentUserId();
    }
    
    /**
     * Send API response
     */
    private function sendResponse($statusCode, $message, $data = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        $response = [
            'status' => $statusCode < 400 ? 'success' : 'error',
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response);
        exit();
    }
}