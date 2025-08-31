<?php
/**
 * Production Environment Configuration
 * Additional security and performance settings for production
 */

// Production-specific security settings
if (APP_ENV === 'production') {
    // Disable error display
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    ini_set('log_errors', 1);
    
    // Set error log location
    ini_set('error_log', ROOT_PATH . '/logs/php_errors.log');
    
    // Hide PHP version
    ini_set('expose_php', 0);
    
    // Session security
    ini_set('session.cookie_secure', 1);
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.use_strict_mode', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Upload security
    ini_set('file_uploads', 1);
    ini_set('upload_max_filesize', '10M');
    ini_set('post_max_size', '12M');
    ini_set('max_file_uploads', 5);
    
    // Disable dangerous functions
    ini_set('disable_functions', 'exec,shell_exec,system,passthru,popen,proc_open,escapeshellarg,escapeshellcmd,file_get_contents,curl_exec,curl_multi_exec');
    
    // Memory and execution limits
    ini_set('memory_limit', '256M');
    ini_set('max_execution_time', 30);
    ini_set('max_input_time', 30);
    
    // Additional headers for production
    if (!headers_sent()) {
        header('X-Robots-Tag: noarchive, nosnippet');
        header('X-UA-Compatible: IE=edge');
    }
}

// Database connection settings for production
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', 'utf8mb4_unicode_ci');

// Cache settings
define('CACHE_ENABLED', true);
define('CACHE_TTL', 3600); // 1 hour

// Rate limiting for production
define('RATE_LIMIT_ENABLED', true);
define('MAX_REQUESTS_PER_MINUTE', 60);
define('MAX_LOGIN_ATTEMPTS_PER_HOUR', 5);

// File upload restrictions
define('UPLOAD_SCAN_ENABLED', true);
define('MAX_UPLOAD_SIZE_MB', 10);
define('ALLOWED_UPLOAD_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xlsx']);
define('UPLOAD_QUARANTINE_DIR', ROOT_PATH . '/storage/quarantine');

// Logging levels
define('LOG_LEVEL_ERROR', 1);
define('LOG_LEVEL_WARNING', 2);
define('LOG_LEVEL_INFO', 3);
define('LOG_LEVEL_DEBUG', 4);
define('CURRENT_LOG_LEVEL', LOG_LEVEL_ERROR); // Only log errors in production

// Email settings for production alerts
define('ADMIN_EMAIL', 'admin@ogbc.org');
define('SECURITY_EMAIL', 'security@ogbc.org');
define('ENABLE_SECURITY_ALERTS', true);

// Content Security Policy settings
define('CSP_ENABLED', true);
define('CSP_REPORT_URI', '/security/csp-report');

// Backup and maintenance
define('BACKUP_ENABLED', true);
define('BACKUP_FREQUENCY', 'daily');
define('MAINTENANCE_MODE', false);

// API rate limiting
define('API_RATE_LIMIT', 100); // requests per hour
define('API_BURST_LIMIT', 10); // requests per minute