<?php
/**
 * Location Model
 * Manages warehouse and storage locations
 */

class Location extends BaseModel {
    protected $table = 'locations';
    protected $primaryKey = 'location_id';
    
    /**
     * Get all active locations
     */
    public function getActiveLocations() {
        $sql = "SELECT location_id, location_code, location_name, location_type, capacity
                FROM {$this->table}
                WHERE status = 'ACTIVE' AND deleted_at IS NULL
                ORDER BY location_name ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get location by ID
     */
    public function getLocationById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE location_id = ? AND deleted_at IS NULL";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get locations by type
     */
    public function getLocationsByType($type) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE location_type = ? AND status = 'ACTIVE' AND deleted_at IS NULL
                ORDER BY location_name ASC";
        
        return $this->db->fetchAll($sql, [$type]);
    }
    
    /**
     * Create new location
     */
    public function createLocation($data) {
        try {
            // Generate location code if not provided
            if (empty($data['location_code'])) {
                $data['location_code'] = $this->generateLocationCode();
            }
            
            $data['status'] = $data['status'] ?? 'ACTIVE';
            
            return $this->create($data);
            
        } catch (Exception $e) {
            error_log("Location creation failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Generate unique location code
     */
    private function generateLocationCode() {
        $sql = "SELECT MAX(CAST(SUBSTRING(location_code, 5) AS UNSIGNED)) as max_code 
                FROM {$this->table} 
                WHERE location_code LIKE 'LOC-%'";
        
        $result = $this->db->fetch($sql);
        $nextNumber = ($result['max_code'] ?? 0) + 1;
        
        return 'LOC-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}