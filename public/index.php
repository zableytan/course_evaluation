<?php
/**
 * Application Entry Point
 * Front controller - all requests route through here
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/Database.php';

// Autoload classes
spl_autoload_register(function ($className) {
    $paths = [
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/services/',
        __DIR__ . '/../app/middleware/',
        __DIR__ . '/../api/v1/',
        __DIR__ . '/../config/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Set default timezone
date_default_timezone_set('Asia/Manila');

// Handle errors gracefully
set_exception_handler(function ($exception) {
    error_log($exception->getMessage());
    
    if (ini_get('display_errors')) {
        echo "<h1>Error</h1>";
        echo "<p>" . $exception->getMessage() . "</p>";
        echo "<pre>" . $exception->getTraceAsString() . "</pre>";
    } else {
        http_response_code(500);
        require_once __DIR__ . '/../views/errors/500.php';
    }
});

// Load and dispatch routes
try {
    require_once __DIR__ . '/../config/web.php';
} catch (Exception $e) {
    error_log("Application error: " . $e->getMessage());
    http_response_code(500);
    require_once __DIR__ . '/../views/errors/500.php';
}