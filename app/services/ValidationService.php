<?php
/**
 * Validation Service
 * Input validation and sanitization
 */

class ValidationService {
    private $errors = [];
    
    /**
     * Get all validation errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Check if validation passed
     */
    public function isValid() {
        return empty($this->errors);
    }
    
    /**
     * Validate email address
     */
    public function validateEmail($email, $fieldName = 'Email') {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        if (empty($email)) {
            $this->errors[] = "$fieldName is required";
            return false;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "$fieldName is invalid";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate date
     */
    public function validateDate($date, $fieldName = 'Date', $allowFuture = false) {
        if (empty($date)) {
            $this->errors[] = "$fieldName is required";
            return false;
        }
        
        $timestamp = strtotime($date);
        
        if ($timestamp === false) {
            $this->errors[] = "$fieldName is not a valid date";
            return false;
        }
        
        if (!$allowFuture && $timestamp > time()) {
            $this->errors[] = "$fieldName cannot be in the future";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate positive number (decimal)
     */
    public function validatePositiveNumber($value, $fieldName = 'Value', $allowZero = true) {
        if (!is_numeric($value)) {
            $this->errors[] = "$fieldName must be a number";
            return false;
        }
        
        $floatVal = floatval($value);
        
        if ($floatVal < 0) {
            $this->errors[] = "$fieldName cannot be negative";
            return false;
        }
        
        if (!$allowZero && $floatVal == 0) {
            $this->errors[] = "$fieldName must be greater than zero";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate required field
     */
    public function validateRequired($value, $fieldName = 'Field') {
        if (empty($value) && $value !== '0' && $value !== 0) {
            $this->errors[] = "$fieldName is required";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate string length
     */
    public function validateLength($value, $min, $max, $fieldName = 'Field') {
        $length = strlen($value);
        
        if ($length < $min) {
            $this->errors[] = "$fieldName must be at least $min characters";
            return false;
        }
        
        if ($length > $max) {
            $this->errors[] = "$fieldName cannot exceed $max characters";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate if value is in allowed list
     */
    public function validateInArray($value, $allowedValues, $fieldName = 'Field') {
        if (!in_array($value, $allowedValues)) {
            $this->errors[] = "$fieldName is not valid";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate unique field in database
     */
    public function validateUnique($table, $field, $value, $excludeId = null, $fieldName = 'Field') {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) as total FROM $table WHERE $field = ?";
        $params = [$value];
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $db->fetch($sql, $params);
        
        if (($result['total'] ?? 0) > 0) {
            $this->errors[] = "$fieldName already exists";
            return false;
        }
        
        return true;
    }
    
    /**
     * Sanitize string input
     */
    public function sanitizeString($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    
    /**
     * Sanitize integer
     */
    public function sanitizeInteger($input) {
        return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
    }
    
    /**
     * Sanitize float/decimal
     */
    public function sanitizeFloat($input) {
        return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, 
                         FILTER_FLAG_ALLOW_FRACTION);
    }
    
    /**
     * Validate SMR Report data
     */
    public function validateSMRData($data) {
        $this->validateRequired($data['production_date'], 'Production Date');
        $this->validateDate($data['production_date'], 'Production Date');
        $this->validateRequired($data['smr_rr_number'], 'RR Number');
        $this->validateRequired($data['supplier_id'], 'Supplier');
        $this->validatePositiveNumber($data['qty_processed_less_rip'], 'Quantity Processed');
        $this->validatePositiveNumber($data['natural_ripe_qty'] ?? 0, 'Natural Ripe');
        $this->validatePositiveNumber($data['bip_qty'] ?? 0, 'BIP');
        
        return $this->isValid();
    }
    
    /**
     * Validate IPR Report data
     */
    public function validateIPRData($data) {
        $this->validateRequired($data['production_date'], 'Production Date');
        $this->validateDate($data['production_date'], 'Production Date');
        $this->validateRequired($data['supplier_id'], 'Supplier');
        $this->validatePositiveNumber($data['tibaginol_kg'] ?? 0, 'Tibaginol');
        $this->validatePositiveNumber($data['bruises_kg'] ?? 0, 'Bruises');
        $this->validatePositiveNumber($data['waste_kg'] ?? 0, 'Waste');
        
        return $this->isValid();
    }
}