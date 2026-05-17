<?php
/**
 * Product Model
 * Manages product master data
 */

class Product extends BaseModel {
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    
    /**
     * Get all active products
     */
    public function getActiveProducts() {
        $sql = "SELECT product_id, product_code, product_name, category, unit
                FROM {$this->table}
                WHERE status = 'ACTIVE' AND deleted_at IS NULL
                ORDER BY product_name ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get product by ID
     */
    public function getProductById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE product_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Create new product
     */
    public function createProduct($data) {
        try {
            // Generate product code if not provided
            if (empty($data['product_code'])) {
                $data['product_code'] = $this->generateProductCode();
            }
            
            $data['status'] = $data['status'] ?? 'ACTIVE';
            
            return $this->create($data);
            
        } catch (Exception $e) {
            error_log("Product creation failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get products by category
     */
    public function getProductsByCategory($category) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE category = ? AND status = 'ACTIVE' AND deleted_at IS NULL
                ORDER BY product_name ASC";
        
        return $this->db->fetchAll($sql, [$category]);
    }
    
    /**
     * Get product categories
     */
    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} 
                WHERE category IS NOT NULL AND category != '' AND deleted_at IS NULL
                ORDER BY category ASC";
        
        $results = $this->db->fetchAll($sql);
        return array_column($results, 'category');
    }
    
    /**
     * Search products
     */
    public function searchProducts($query) {
        $sql = "SELECT * FROM {$this->table}
                WHERE (product_name LIKE ? OR product_code LIKE ? OR category LIKE ?)
                AND deleted_at IS NULL
                ORDER BY product_name ASC
                LIMIT 20";
        
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }
    
    /**
     * Generate unique product code
     */
    private function generateProductCode() {
        $year = date('Y');
        $month = date('m');
        
        $sql = "SELECT MAX(CAST(SUBSTRING(product_code, 9) AS UNSIGNED)) as max_code 
                FROM {$this->table} 
                WHERE product_code LIKE ?";
        
        $result = $this->db->fetch($sql, ["PRD-{$year}{$month}%"]);
        $nextNumber = ($result['max_code'] ?? 0) + 1;
        
        return "PRD-{$year}{$month}" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}