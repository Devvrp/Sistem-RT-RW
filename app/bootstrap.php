<?php
// app/bootstrap.php
// File ini memuat semua dependencies yang diperlukan

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('VIEW_PATH', BASE_PATH . '/views');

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

// Load Core Classes
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/App.php';
require_once APP_PATH . '/Core/Builder.php';

// Load Models
require_once APP_PATH . '/Models/Database.php';
require_once APP_PATH . '/Models/UserModel.php';
require_once APP_PATH . '/Models/WargaModel.php';
require_once APP_PATH . '/Models/PengumumanModel.php';
require_once APP_PATH . '/Models/SuratModel.php';

// Load Helpers (IMPORTANT: Load before views)
require_once APP_PATH . '/Helpers/AuthHelper.php';
require_once APP_PATH . '/Helpers/CSRFHelper.php';
require_once APP_PATH . '/Helpers/FlashHelper.php';
require_once APP_PATH . '/Helpers/Validation.php';

// Load Controllers
$controllers = glob(APP_PATH . '/Controllers/*.php');
foreach ($controllers as $controller) {
    require_once $controller;
}

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === 'true' ? 1 : 0);
ini_set('log_errors', 1);

// Create logs directory if not exists
$logDir = BASE_PATH . '/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}
ini_set('error_log', $logDir . '/error.log');

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    if (getenv('APP_DEBUG') === 'true') {
        echo "<div style='background: #fee; border: 1px solid #f00; padding: 10px; margin: 10px;'>";
        echo "<strong>Error [$errno]:</strong> $errstr<br>";
        echo "<strong>File:</strong> $errfile<br>";
        echo "<strong>Line:</strong> $errline";
        echo "</div>";
    } else {
        echo "Terjadi kesalahan pada sistem.";
    }
    
    return true;
});

// Exception handler
set_exception_handler(function($exception) {
    error_log("Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    
    if (getenv('APP_DEBUG') === 'true') {
        echo "<div style='background: #fee; border: 1px solid #f00; padding: 10px; margin: 10px;'>";
        echo "<strong>Exception:</strong> " . $exception->getMessage() . "<br>";
        echo "<strong>File:</strong> " . $exception->getFile() . "<br>";
        echo "<strong>Line:</strong> " . $exception->getLine() . "<br>";
        echo "<pre>" . $exception->getTraceAsString() . "</pre>";
        echo "</div>";
    } else {
        echo "Sistem mengalami gangguan.";
    }
});

// Helper function untuk load view
function view($viewPath, $data = []) {
    extract($data);
    $viewFile = VIEW_PATH . '/' . $viewPath . '.php';
    
    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        throw new Exception("View tidak ditemukan: $viewPath");
    }
}

// Helper function untuk redirect
function redirect($path) {
    header("Location: $path");
    exit;
}