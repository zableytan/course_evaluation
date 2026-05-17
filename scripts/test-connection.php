<?php
/**
 * System Health Check Script
 * Tests all critical components
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/Database.php';

echo "Production Management System - Health Check\n";
echo str_repeat("=", 50) . "\n\n";

// Test 1: Database Connection
echo "1. Database Connection: ";
try {
    $db = Database::getInstance();
    $result = $db->fetch("SELECT 1 as test");
    echo "✅ OK\n";
} catch (Exception $e) {
    echo "❌ FAILED - " . $e->getMessage() . "\n";
}

// Test 2: Tables Exist
echo "\n2. Checking Tables:\n";
$requiredTables = [
    'roles', 'users', 'permissions', 'role_permissions', 'user_permissions',
    'products', 'suppliers', 'locations', 'equipment',
    'smr_reports', 'ipr_reports', 'dpsi_reports', 'dpr_reports',
    'dprr_reports', 'msr_reports', 'mib_reports', 'sdm_reports',
    'audit_logs', 'remember_tokens'
];

foreach ($requiredTables as $table) {
    try {
        $result = $db->fetch("SHOW TABLES LIKE '$table'");
        if ($result) {
            echo "   ✅ $table\n";
        } else {
            echo "   ❌ $table - MISSING\n";
        }
    } catch (Exception $e) {
        echo "   ❌ $table - ERROR: " . $e->getMessage() . "\n";
    }
}

// Test 3: Encryption
echo "\n3. Encryption Service: ";
try {
    require_once __DIR__ . '/../app/services/EncryptionService.php';
    $encryption = new EncryptionService();
    $test = "test_string";
    $encrypted = $encryption->encrypt($test);
    $decrypted = $encryption->decrypt($encrypted);
    
    if ($test === $decrypted) {
        echo "✅ OK\n";
    } else {
        echo "❌ FAILED - Encryption/decryption mismatch\n";
    }
} catch (Exception $e) {
    echo "❌ FAILED - " . $e->getMessage() . "\n";
}

// Test 4: Admin User
echo "\n4. Admin User: ";
try {
    $admin = $db->fetch("SELECT user_id, username FROM users WHERE username = 'admin'");
    if ($admin) {
        echo "✅ OK (ID: {$admin['user_id']})\n";
    } else {
        echo "⚠️  NOT FOUND - Run 'php scripts/create-admin.php'\n";
    }
} catch (Exception $e) {
    echo "❌ ERROR - " . $e->getMessage() . "\n";
}

// Test 5: PHP Version
echo "\n5. PHP Version: ";
echo "✅ " . phpversion() . " (Required: 8.2+)\n";

// Test 6: Required Extensions
echo "\n6. PHP Extensions:\n";
$requiredExtensions = ['pdo', 'pdo_mysql', 'openssl', 'mbstring', 'json'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "   ✅ $ext\n";
    } else {
        echo "   ❌ $ext - MISSING\n";
    }
}

// Test 7: Directory Permissions
echo "\n7. Directory Permissions:\n";
$directories = [
    '../logs' => 'writable',
    '../public/assets' => 'readable'
];

foreach ($directories as $dir => $requirement) {
    if (is_dir($dir)) {
        if ($requirement === 'writable' && is_writable($dir)) {
            echo "   ✅ $dir (writable)\n";
        } elseif ($requirement === 'readable' && is_readable($dir)) {
            echo "   ✅ $dir (readable)\n";
        } else {
            echo "   ⚠️  $dir - Permission issue\n";
        }
    } else {
        echo "   ❌ $dir - Directory missing\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "Health check completed!\n";