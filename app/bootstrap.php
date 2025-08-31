<?php
/**
 * Bootstrap file for Royal Ambassadors OGBC Portal
 * Handles autoloading, session start, error reporting, loads config files
 */

// Start session with secure settings
if (session_status() == PHP_SESSION_NONE) {
    // Secure session configuration
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.gc_maxlifetime', 3600); // 1 hour
    
    session_start();
    
    // Regenerate session ID periodically for security
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Set timezone
date_default_timezone_set('America/New_York');

// Define paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/Views');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// Error reporting based on environment
require_once CONFIG_PATH . '/app.php';

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// Create logs directory if it doesn't exist
if (!is_dir(ROOT_PATH . '/logs')) {
    mkdir(ROOT_PATH . '/logs', 0755, true);
}

// Load configuration files
require_once CONFIG_PATH . '/database.php';
require_once CONFIG_PATH . '/constants.php';

// Load production configuration if in production
if (APP_ENV === 'production') {
    require_once CONFIG_PATH . '/production.php';
}

// Simple autoloader
spl_autoload_register(function ($className) {
    // Convert namespace to directory structure
    $className = str_replace('\\', '/', $className);
    
    // Remove 'App/' prefix if present
    if (strpos($className, 'App/') === 0) {
        $className = substr($className, 4);
    }
    
    $file = APP_PATH . '/' . $className . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load helper functions
require_once APP_PATH . '/helpers.php';

// Initialize security measures
require_once APP_PATH . '/security.php';

// Check for session timeout
if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        if (!headers_sent()) {
            header('Location: /login?timeout=1');
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

// Initialize CSRF protection
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}