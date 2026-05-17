<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    $db->exec('ALTER TABLE audit_logs MODIFY COLUMN table_name VARCHAR(50) NULL DEFAULT NULL;');
    $db->exec('ALTER TABLE audit_logs MODIFY COLUMN record_id INT NULL DEFAULT NULL;');
    echo 'Audit logs table altered successfully.';
} catch (Exception $e) {
    echo 'Error altering audit logs table: ' . $e->getMessage();
}
?>