<?php
// public/index.php

session_start();

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load environment variables
if (file_exists(BASE_PATH . '/.env')) {
    $lines = file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(sprintf('%s=%s', trim($name), trim($value)));
    }
}

// Autoload classes
spl_autoload_register(function ($class) {
    $directories = [
        BASE_PATH . '/app/Core/',
        BASE_PATH . '/app/Controllers/',
        BASE_PATH . '/app/Models/',
        BASE_PATH . '/app/Helpers/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load all helpers manually (ensure they're available in views)
require_once BASE_PATH . '/app/Helpers/AuthHelper.php';
require_once BASE_PATH . '/app/Helpers/CSRFHelper.php';
require_once BASE_PATH . '/app/Helpers/FlashHelper.php';
require_once BASE_PATH . '/app/Helpers/Validation.php';

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        echo "Terjadi kesalahan pada sistem. Silakan hubungi administrator.";
    }
    
    return true;
});

// Exception handler
set_exception_handler(function($exception) {
    error_log("Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        echo "Terjadi kesalahan pada sistem. Silakan hubungi administrator.";
    }
});

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 1);  // Set to 0 in production
ini_set('log_errors', 1);
ini_set('error_log', BASE_PATH . '/logs/error.log');

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        echo "Terjadi kesalahan pada sistem. Silakan hubungi administrator.";
    }
    
    return true;
});

// Exception handler
set_exception_handler(function($exception) {
    error_log("Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    
    if (php_sapi_name() !== 'cli') {
        http_response_code(500);
        echo "Terjadi kesalahan pada sistem. Silakan hubungi administrator.";
    }
});

// Initialize App
try {
    $app = new App();
} catch (Exception $e) {
    error_log("Fatal error: " . $e->getMessage());
    http_response_code(500);
    echo "Sistem mengalami gangguan. Silakan coba lagi nanti.";
}