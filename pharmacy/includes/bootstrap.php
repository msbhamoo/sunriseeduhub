<?php
// Define root paths
define('SITE_ROOT', realpath(dirname(dirname(__DIR__)))); // Points to /sunrise
define('PHARMACY_ROOT', realpath(__DIR__ . '/..')); // Points to /sunrise/pharmacy
define('ADMIN_ROOT', realpath(SITE_ROOT . '/admin')); // Points to /sunrise/admin

// Common database utilities and configurations
if (file_exists(ADMIN_ROOT . '/config.php')) {
    require_once ADMIN_ROOT . '/config.php';
} else {
    error_log('Error: Admin config file not found at ' . ADMIN_ROOT . '/config.php');
    die('Configuration error. Please contact the administrator.');
}

if (file_exists(ADMIN_ROOT . '/db_utils.php')) {
    require_once ADMIN_ROOT . '/db_utils.php';
} else {
    error_log('Error: Database utilities file not found at ' . ADMIN_ROOT . '/db_utils.php');
    die('Configuration error. Please contact the administrator.');
}

// Pharmacy specific configurations
require_once PHARMACY_ROOT . '/includes/config.php';

// Initialize database connection
global $pdo;
if (!isset($pdo)) {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    } catch(PDOException $e) {
        error_log("Connection failed: " . $e->getMessage());
        $pdo = null;
    }
}

// Common functions
function getAbsolutePath($relativePath) {
    return PHARMACY_ROOT . '/' . ltrim($relativePath, '/');
}

// Security functions
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Session handling
if (!session_id()) {
    session_start();
}

// Error reporting in development
if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
