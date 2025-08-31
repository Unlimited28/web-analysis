<?php
/**
 * Application Configuration
 * Store global app config (app name, environment, debug mode)
 */

// Load environment variables
require_once __DIR__ . '/config.php';

// Application settings
define('APP_NAME', $_ENV['APP_NAME'] ?? 'Royal Ambassadors OBC Portal');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_DEBUG', APP_ENV === 'development');
define('BASE_URL', rtrim($_ENV['BASE_URL'] ?? 'http://localhost', '/'));
define('APP_KEY', $_ENV['APP_KEY'] ?? 'your-secret-key-here');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('ACCOUNT_LOCKOUT_TIME', 900); // 15 minutes
define('PASSWORD_MIN_LENGTH', 8);
define('CSRF_TOKEN_EXPIRY', 3600); // 1 hour

// Rate limiting
define('RATE_LIMIT_LOGIN', 5); // attempts per minute
define('RATE_LIMIT_GENERAL', 60); // requests per minute

// File upload settings
define('MAX_FILE_SIZE', (int)($_ENV['MAX_FILE_SIZE'] ?? 5242880)); // 5MB
define('ALLOWED_IMAGE_TYPES', explode(',', $_ENV['ALLOWED_IMAGE_TYPES'] ?? 'jpg,jpeg,png,gif'));
define('ALLOWED_DOC_TYPES', explode(',', $_ENV['ALLOWED_DOC_TYPES'] ?? 'pdf,doc,docx'));

// Pagination
define('ITEMS_PER_PAGE', 20);

// Email settings (add to .env file)
define('SMTP_HOST', $_ENV['SMTP_HOST'] ?? '');
define('SMTP_PORT', $_ENV['SMTP_PORT'] ?? 587);
define('SMTP_USERNAME', $_ENV['SMTP_USERNAME'] ?? '');
define('SMTP_PASSWORD', $_ENV['SMTP_PASSWORD'] ?? '');
define('FROM_EMAIL', $_ENV['FROM_EMAIL'] ?? 'noreply@ogbc.org');
define('FROM_NAME', $_ENV['FROM_NAME'] ?? 'Royal Ambassadors OGBC');

// Two-factor authentication
define('TOTP_ISSUER', APP_NAME);
define('TOTP_PERIOD', 30);
define('TOTP_DIGITS', 6);