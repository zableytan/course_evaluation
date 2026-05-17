<?php
/**
 * Audit Service
 * Tracks all CRUD operations for compliance
 */

class AuditService {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Log a create operation
     */
    public function logCreate($userId, $table, $recordId, $newData) {
        return $this->log($userId, 'CREATE', $table, $recordId, null, $newData);
    }
    
    /**
     * Log an update operation
     */
    public function logUpdate($userId, $table, $recordId, $oldData, $newData) {
        return $this->log($userId, 'UPDATE', $table, $recordId, $oldData, $newData);
    }
    
    /**
     * Log a delete operation
     */
    public function logDelete($userId, $table, $recordId, $oldData) {
        return $this->log($userId, 'DELETE', $table, $recordId, $oldData, null);
    }
    
    /**
     * Log a read/view operation
     */
    public function logView($userId, $table, $recordId) {
        return $this->log($userId, 'VIEW', $table, $recordId, null, null);
    }
    
    /**
     * Core logging function
     */
    private function log($userId, $action, $table, $recordId, $oldData, $newData) {
        try {
            $data = [
                'user_id' => $userId,
                'action' => $action,
                'table_name' => $table,
                'record_id' => $recordId,
                'old_values' => $oldData ? json_encode($oldData) : null,
                'new_values' => $newData ? json_encode($newData) : null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            
            $sql = "INSERT INTO audit_logs ($columns) VALUES ($placeholders)";
            
            return $this->db->insert($sql, array_values($data));
            
        } catch (Exception $e) {
            error_log("Audit log failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get audit logs for a specific record
     */
    public function getRecordHistory($table, $recordId) {
        $sql = "SELECT al.*, u.username 
                FROM audit_logs al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                WHERE al.table_name = ? AND al.record_id = ? 
                ORDER BY al.created_at DESC";
        
        return $this->db->fetchAll($sql, [$table, $recordId]);
    }
    
    /**
     * Get user activity log
     */
    public function getUserActivity($userId, $limit = 50) {
        $sql = "SELECT * FROM audit_logs 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$userId, $limit]);
    }
    
    /**
     * Get all audit logs with filters
     */
    public function getFilteredLogs($filters = [], $page = 1, $limit = 50) {
        $conditions = [];
        $params = [];
        
        if (isset($filters['user_id'])) {
            $conditions[] = "al.user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (isset($filters['action'])) {
            $conditions[] = "al.action = ?";
            $params[] = $filters['action'];
        }
        
        if (isset($filters['table_name'])) {
            $conditions[] = "al.table_name = ?";
            $params[] = $filters['table_name'];
        }
        
        if (isset($filters['date_from'])) {
            $conditions[] = "al.created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (isset($filters['date_to'])) {
            $conditions[] = "al.created_at <= ?";
            $params[] = $filters['date_to'];
        }
        
        $whereClause = '';
        if (!empty($conditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $conditions);
        }
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT al.*, u.username 
                FROM audit_logs al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                $whereClause 
                ORDER BY al.created_at DESC 
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
}