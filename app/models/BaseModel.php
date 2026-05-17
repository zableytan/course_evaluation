<?php
/**
 * Base Model Class
 * All models extend this for common CRUD operations
 */

class BaseModel {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create a new record
     */
    public function create($data) {
        try {
            // Add timestamps
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            
            // Build INSERT query
            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            
            $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
            
            return $this->db->insert($sql, array_values($data));
            
        } catch(Exception $e) {
            error_log("Create failed in {$this->table}: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get record by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update a record
     */
    public function update($id, $data) {
        try {
            $data['updated_at'] = date('Y-m-d H:i:s');
            
            $sets = [];
            $params = [];
            
            foreach($data as $key => $value) {
                $sets[] = "$key = ?";
                $params[] = $value;
            }
            
            $params[] = $id; // For WHERE clause
            
            $setClause = implode(', ', $sets);
            $sql = "UPDATE {$this->table} SET $setClause WHERE {$this->primaryKey} = ?";
            
            return $this->db->update($sql, $params);
            
        } catch(Exception $e) {
            error_log("Update failed in {$this->table}: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Delete a record (soft delete)
     */
    public function delete($id) {
        // Soft delete - set deleted_at
        $data = [
            'deleted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->update($id, $data);
    }
    
    /**
     * Hard delete a record
     */
    public function hardDelete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->delete($sql, [$id]);
    }
    
    /**
     * Get all records (with optional pagination)
     */
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Get filtered records
     */
    public function getFiltered($filters, $page = 1, $limit = 20) {
        $conditions = [];
        $params = [];
        
        // Add deleted_at IS NULL condition
        $conditions[] = "deleted_at IS NULL";
        
        // Add filter conditions
        foreach($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                if (is_array($value)) {
                    // For range filters
                    if (isset($value['from'])) {
                        $conditions[] = "$key >= ?";
                        $params[] = $value['from'];
                    }
                    if (isset($value['to'])) {
                        $conditions[] = "$key <= ?";
                        $params[] = $value['to'];
                    }
                } else {
                    $conditions[] = "$key = ?";
                    $params[] = $value;
                }
            }
        }
        
        $whereClause = implode(' AND ', $conditions);
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT * FROM {$this->table} WHERE $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Count records (with optional filters)
     */
    public function count($filters = []) {
        $conditions = ["deleted_at IS NULL"];
        $params = [];
        
        foreach($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $conditions[] = "$key = ?";
                $params[] = $value;
            }
        }
        
        $whereClause = implode(' AND ', $conditions);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE $whereClause";
        
        $result = $this->db->fetch($sql, $params);
        return $result['total'] ?? 0;
    }
    
    /**
     * Check if record exists
     */
    public function exists($field, $value, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE $field = ?";
        $params = [$value];
        
        if ($excludeId !== null) {
            $sql .= " AND {$this->primaryKey} != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return ($result['total'] ?? 0) > 0;
    }
}