<?php
/**
 * Supplier Model
 * Manages supplier master data
 */

class Supplier extends BaseModel {
    protected $table = 'suppliers';
    protected $primaryKey = 'supplier_id';
    
    private $validationService;
    private $encryptionService;
    
    public function __construct() {
        parent::__construct();
        $this->validationService = new ValidationService();
        $this->encryptionService = new EncryptionService();
    }
    
    /**
     * Get all active suppliers
     */
    public function getActiveSuppliers() {
        $sql = "SELECT supplier_id, supplier_code, supplier_name, category, rating
                FROM {$this->table}
                WHERE status = 'ACTIVE' AND deleted_at IS NULL
                ORDER BY supplier_name ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get supplier with full details
     */
    public function getSupplierById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE supplier_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get suppliers with performance metrics
     */
    public function getSuppliersWithPerformance($dateFrom = null, $dateTo = null) {
        $params = [];
        $dateCondition = "";
        
        if ($dateFrom && $dateTo) {
            $dateCondition = "AND smr.production_date BETWEEN ? AND ?";
            $params = [$dateFrom, $dateTo];
        }
        
        $sql = "SELECT 
                    s.*,
                    COUNT(smr.smr_id) as total_deliveries,
                    COALESCE(SUM(smr.qty_processed_less_rip), 0) as total_quantity,
                    COALESCE(AVG(smr.percentage_recovery), 0) as avg_recovery,
                    MAX(smr.production_date) as last_delivery_date
                FROM {$this->table} s
                LEFT JOIN smr_reports smr ON s.supplier_id = smr.supplier_id 
                    AND smr.deleted_at IS NULL
                    $dateCondition
                WHERE s.deleted_at IS NULL
                GROUP BY s.supplier_id
                ORDER BY avg_recovery DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Create new supplier
     */
    public function createSupplier($data) {
        try {
            // Generate supplier code
            $data['supplier_code'] = $this->generateSupplierCode();
            
            // Encrypt sensitive data if present
            if (isset($data['bank_details']) && !empty($data['bank_details'])) {
                $data['bank_details_encrypted'] = $this->encryptionService->encrypt(
                    json_encode($data['bank_details'])
                );
                unset($data['bank_details']);
            }
            
            $data['status'] = $data['status'] ?? 'ACTIVE';
            
            return $this->create($data);
            
        } catch (Exception $e) {
            error_log("Supplier creation failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Update supplier
     */
    public function updateSupplier($id, $data) {
        try {
            // Encrypt bank details if provided
            if (isset($data['bank_details']) && !empty($data['bank_details'])) {
                $data['bank_details_encrypted'] = $this->encryptionService->encrypt(
                    json_encode($data['bank_details'])
                );
                unset($data['bank_details']);
            }
            
            return $this->update($id, $data);
            
        } catch (Exception $e) {
            error_log("Supplier update failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get decrypted bank details
     */
    public function getBankDetails($id) {
        $supplier = $this->getSupplierById($id);
        
        if ($supplier && !empty($supplier['bank_details_encrypted'])) {
            $decrypted = $this->encryptionService->decrypt($supplier['bank_details_encrypted']);
            return json_decode($decrypted, true);
        }
        
        return null;
    }
    
    /**
     * Search suppliers
     */
    public function searchSuppliers($query) {
        $sql = "SELECT * FROM {$this->table}
                WHERE (supplier_name LIKE ? OR supplier_code LIKE ? OR contact_person LIKE ?)
                AND deleted_at IS NULL
                ORDER BY supplier_name ASC
                LIMIT 20";
        
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }
    
    /**
     * Get supplier categories
     */
    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} 
                WHERE category IS NOT NULL AND category != '' AND deleted_at IS NULL
                ORDER BY category ASC";
        
        $results = $this->db->fetchAll($sql);
        return array_column($results, 'category');
    }
    
    /**
     * Generate unique supplier code
     */
    private function generateSupplierCode() {
        $sql = "SELECT MAX(CAST(SUBSTRING(supplier_code, 5) AS UNSIGNED)) as max_code 
                FROM {$this->table} 
                WHERE supplier_code LIKE 'SUP-%'";
        
        $result = $this->db->fetch($sql);
        $nextNumber = ($result['max_code'] ?? 0) + 1;
        
        return 'SUP-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}