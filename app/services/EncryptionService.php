<?php
/**
 * Encryption Service
 * Handles password hashing and data encryption
 */

class EncryptionService {
    private $encryptionKey;
    private $cipher = 'aes-256-cbc';
    
    public function __construct() {
        // Get encryption key from environment
        $this->encryptionKey = $_ENV['ENCRYPTION_KEY'] ?? null;
        if (empty($this->encryptionKey)) {
            throw new Exception('ENCRYPTION_KEY environment variable is not set. Please configure it for security.');
        }
        
        // Ensure key is exactly 32 bytes for AES-256
        if (strlen($this->encryptionKey) !== 32) {
            $this->encryptionKey = hash('sha256', $this->encryptionKey, true);
        }
    }
    
    /**
     * Hash password using bcrypt
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verify password against hash
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Encrypt sensitive data
     */
    public function encrypt($plaintext) {
        try {
            // Generate initialization vector
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
            
            // Encrypt the data
            $encrypted = openssl_encrypt(
                $plaintext,
                $this->cipher,
                $this->encryptionKey,
                0,
                $iv
            );
            
            // Combine IV and encrypted data
            $combined = base64_encode($iv . $encrypted);
            
            return $combined;
            
        } catch(Exception $e) {
            error_log("Encryption failed: " . $e->getMessage());
            throw new Exception("Data encryption failed");
        }
    }
    
    /**
     * Decrypt sensitive data
     */
    public function decrypt($ciphertext) {
        try {
            // Decode from base64
            $combined = base64_decode($ciphertext);
            
            // Extract IV
            $ivLength = openssl_cipher_iv_length($this->cipher);
            $iv = substr($combined, 0, $ivLength);
            
            // Extract encrypted data
            $encrypted = substr($combined, $ivLength);
            
            // Decrypt
            $decrypted = openssl_decrypt(
                $encrypted,
                $this->cipher,
                $this->encryptionKey,
                0,
                $iv
            );
            
            return $decrypted;
            
        } catch(Exception $e) {
            error_log("Decryption failed: " . $e->getMessage());
            throw new Exception("Data decryption failed");
        }
    }
    
    /**
     * Generate random token
     */
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Generate CSRF token
     */
    public function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = $this->generateToken();
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }
}