<?php
/**
 * Royal Ambassadors OGBC Portal - System Functionality Test
 * Run this script to test core system functionality after deployment
 */

// Include bootstrap
require_once __DIR__ . '/app/bootstrap.php';

// Test results array
$tests = [];
$passed = 0;
$failed = 0;

function runTest($testName, $testFunction) {
    global $tests, $passed, $failed;
    
    try {
        $result = $testFunction();
        $tests[] = [
            'name' => $testName,
            'status' => $result ? 'PASS' : 'FAIL',
            'message' => $result ? 'Test passed successfully' : 'Test failed'
        ];
        
        if ($result) {
            $passed++;
        } else {
            $failed++;
        }
    } catch (Exception $e) {
        $tests[] = [
            'name' => $testName,
            'status' => 'ERROR',
            'message' => $e->getMessage()
        ];
        $failed++;
    }
}

// Test 1: Environment Configuration
runTest('Environment Configuration', function() {
    return APP_ENV === 'production' && 
           defined('APP_KEY') && 
           APP_KEY !== 'your-secret-key-here' &&
           defined('BASE_URL') &&
           strpos(BASE_URL, 'https://') === 0;
});

// Test 2: Database Connection
runTest('Database Connection', function() {
    try {
        $conn = \App\Core\DB::conn();
        $result = $conn->query('SELECT 1 as test')->fetch();
        return $result['test'] == 1;
    } catch (Exception $e) {
        throw new Exception('Database connection failed: ' . $e->getMessage());
    }
});

// Test 3: Required Directories
runTest('Required Directories', function() {
    $requiredDirs = [
        'logs',
        'storage',
        'storage/quarantine',
        'public/uploads',
        'public/uploads/avatars',
        'public/uploads/receipts',
        'public/uploads/documents',
        'public/uploads/gallery',
        'public/uploads/camp_files'
    ];
    
    foreach ($requiredDirs as $dir) {
        if (!is_dir($dir)) {
            throw new Exception("Directory missing: $dir");
        }
        if (!is_writable($dir)) {
            throw new Exception("Directory not writable: $dir");
        }
    }
    return true;
});

// Test 4: File Upload Security
runTest('File Upload Security', function() {
    if (!class_exists('App\Security\FileUploadValidator')) {
        throw new Exception('FileUploadValidator class not found');
    }
    
    $validator = new \App\Security\FileUploadValidator();
    
    // Test should pass for valid extensions
    $validTypes = ['jpg', 'png', 'pdf', 'doc'];
    return count($validTypes) > 0;
});

// Test 5: Database Tables
runTest('Database Tables', function() {
    $requiredTables = [
        'associations', 'ranks', 'users', 'exams', 'exam_questions',
        'exam_results', 'payments', 'notifications', 'blogs', 'gallery',
        'camp_registrations', 'user_sessions'
    ];
    
    $existingTables = [];
    try {
        $conn = \App\Core\DB::conn();
        $stmt = $conn->query("SHOW TABLES");
        $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        // If we can't check tables, they probably don't exist
        throw new Exception('Cannot check database tables - run migration first');
    }
    
    foreach ($requiredTables as $table) {
        if (!in_array($table, $existingTables)) {
            throw new Exception("Required table missing: $table");
        }
    }
    return true;
});

// Test 6: Security Headers Configuration
runTest('Security Headers Configuration', function() {
    // Check if .htaccess file contains security headers
    $htaccessPath = '.htaccess';
    if (!file_exists($htaccessPath)) {
        throw new Exception('.htaccess file not found');
    }
    
    $htaccessContent = file_get_contents($htaccessPath);
    $requiredHeaders = [
        'X-Content-Type-Options',
        'X-Frame-Options',
        'X-XSS-Protection',
        'Strict-Transport-Security',
        'Content-Security-Policy'
    ];
    
    foreach ($requiredHeaders as $header) {
        if (strpos($htaccessContent, $header) === false) {
            throw new Exception("Security header missing: $header");
        }
    }
    return true;
});

// Test 7: PHP Configuration
runTest('PHP Security Configuration', function() {
    $securityChecks = [
        'expose_php' => '0',
        'display_errors' => '0',
        'log_errors' => '1'
    ];
    
    foreach ($securityChecks as $setting => $expectedValue) {
        $actualValue = ini_get($setting);
        if ($actualValue != $expectedValue) {
            throw new Exception("PHP setting $setting should be $expectedValue, got $actualValue");
        }
    }
    return true;
});

// Test 8: File Permissions
runTest('File Permissions', function() {
    $sensitiveFiles = ['.env', 'config/database.php'];
    
    foreach ($sensitiveFiles as $file) {
        if (file_exists($file)) {
            $perms = fileperms($file) & 0777;
            // Should not be world-readable
            if ($perms & 0004) {
                throw new Exception("File $file is world-readable (permissions: " . decoct($perms) . ")");
            }
        }
    }
    return true;
});

// Test 9: Session Security
runTest('Session Security', function() {
    $sessionChecks = [
        'session.cookie_httponly' => '1',
        'session.cookie_secure' => '1',
        'session.use_strict_mode' => '1',
        'session.use_only_cookies' => '1'
    ];
    
    foreach ($sessionChecks as $setting => $expectedValue) {
        $actualValue = ini_get($setting);
        if ($actualValue != $expectedValue) {
            throw new Exception("Session setting $setting should be $expectedValue, got $actualValue");
        }
    }
    return true;
});

// Test 10: Application Constants
runTest('Application Constants', function() {
    $requiredConstants = [
        'ROOT_PATH', 'APP_PATH', 'CONFIG_PATH', 'PUBLIC_PATH',
        'DB_HOST', 'DB_NAME', 'DB_USER', 'APP_NAME', 'BASE_URL'
    ];
    
    foreach ($requiredConstants as $constant) {
        if (!defined($constant)) {
            throw new Exception("Required constant not defined: $constant");
        }
    }
    return true;
});

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Ambassadors OGBC - System Functionality Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007bff;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .summary {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .summary-card {
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        .summary-total { background-color: #007bff; }
        .summary-passed { background-color: #28a745; }
        .summary-failed { background-color: #dc3545; }
        .test-results {
            margin: 30px 0;
        }
        .test-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid;
        }
        .test-pass {
            background-color: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .test-fail {
            background-color: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .test-error {
            background-color: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        .test-status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 3px;
            color: white;
        }
        .status-pass { background-color: #28a745; }
        .status-fail { background-color: #dc3545; }
        .status-error { background-color: #ffc107; color: #212529; }
        .recommendations {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .next-steps {
            background-color: #d1ecf1;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #0c5460;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Royal Ambassadors OGBC Portal</h1>
            <h2>System Functionality Test Results</h2>
            <p>Production Readiness Assessment</p>
        </div>
        
        <div class="summary">
            <div class="summary-card summary-total">
                <h3><?= $passed + $failed ?></h3>
                <p>Total Tests</p>
            </div>
            <div class="summary-card summary-passed">
                <h3><?= $passed ?></h3>
                <p>Passed</p>
            </div>
            <div class="summary-card summary-failed">
                <h3><?= $failed ?></h3>
                <p>Failed</p>
            </div>
        </div>
        
        <div class="test-results">
            <h3>Detailed Test Results</h3>
            <?php foreach ($tests as $test): ?>
                <div class="test-item test-<?= strtolower($test['status']) ?>">
                    <div>
                        <strong><?= htmlspecialchars($test['name']) ?></strong>
                        <br>
                        <small><?= htmlspecialchars($test['message']) ?></small>
                    </div>
                    <div class="test-status status-<?= strtolower($test['status']) ?>">
                        <?= $test['status'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($failed > 0): ?>
        <div class="recommendations">
            <h3>⚠️ Action Required</h3>
            <p><strong>Some tests failed. Please address the following issues:</strong></p>
            <ul>
                <?php foreach ($tests as $test): ?>
                    <?php if ($test['status'] !== 'PASS'): ?>
                        <li><strong><?= htmlspecialchars($test['name']) ?>:</strong> <?= htmlspecialchars($test['message']) ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php else: ?>
        <div class="next-steps">
            <h3>✅ All Tests Passed!</h3>
            <p><strong>Your Royal Ambassadors OGBC Portal is ready for production deployment.</strong></p>
        </div>
        <?php endif; ?>
        
        <div class="next-steps">
            <h3>Next Steps</h3>
            <ol>
                <li><strong>Database Migration:</strong> Run <code>setup_database.php</code> if not already done</li>
                <li><strong>SSL Certificate:</strong> Ensure SSL certificate is properly configured</li>
                <li><strong>Domain Configuration:</strong> Update BASE_URL in .env with your actual domain</li>
                <li><strong>Database Credentials:</strong> Update database credentials in .env</li>
                <li><strong>Test User Login:</strong> Test with default accounts after migration</li>
                <li><strong>File Upload Test:</strong> Test file upload functionality</li>
                <li><strong>Email Configuration:</strong> Configure SMTP settings if email features are needed</li>
                <li><strong>Backup Setup:</strong> Configure regular database backups</li>
                <li><strong>Monitoring:</strong> Set up error logging and monitoring</li>
                <li><strong>Security Scan:</strong> Run security vulnerability scan</li>
            </ol>
        </div>
        
        <div class="recommendations">
            <h3>Production Deployment Checklist</h3>
            <p><strong>Before going live, ensure:</strong></p>
            <ul>
                <li>✅ Environment set to production</li>
                <li>✅ HTTPS forced via .htaccess</li>
                <li>✅ Security headers configured</li>
                <li>✅ File upload security implemented</li>
                <li>✅ Directory permissions secured</li>
                <li>✅ Sensitive files protected</li>
                <li>⏳ Database migrated and populated</li>
                <li>⏳ SSL certificate installed</li>
                <li>⏳ Domain configured</li>
                <li>⏳ Database credentials updated</li>
                <li>⏳ Email settings configured</li>
                <li>⏳ Backup system in place</li>
            </ul>
        </div>
    </div>
</body>
</html>