<?php
/**
 * ============================================================
 * IT Helpdesk Ticket Management System
 * Main Configuration File
 * ============================================================
 */

// ── Environment ──────────────────────────────────────────────
define('APP_ENV',     'development'); // 'production' on live
define('APP_DEBUG',   true);

// ── Application ───────────────────────────────────────────────
define('APP_NAME',    'IT Helpdesk System');
define('APP_VERSION', '1.0.0');
define('APP_URL',     'http://localhost/helpdesk');  // Change for production

// ── Paths ─────────────────────────────────────────────────────
define('ROOT_PATH',    dirname(__DIR__));
define('CONFIG_PATH',  ROOT_PATH . '/config');
define('CONTROLLERS',  ROOT_PATH . '/controllers');
define('MODELS_PATH',  ROOT_PATH . '/models');
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('INCLUDES',     ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/assets/uploads');
define('UPLOADS_URL',  APP_URL   . '/assets/uploads');

// ── Database ──────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASS',     '');          // Change for production
define('DB_NAME',     'helpdesk_db');
define('DB_CHARSET',  'utf8mb4');
define('DB_PORT',     3306);

// ── Session ───────────────────────────────────────────────────
define('SESSION_NAME',    'helpdesk_sess');
define('SESSION_LIFETIME', 3600); // 1 hour

// ── Security ──────────────────────────────────────────────────
define('CSRF_TOKEN_NAME', 'csrf_token');
define('HASH_ALGO',       PASSWORD_BCRYPT);
define('HASH_COST',       10);

// ── Upload Settings ───────────────────────────────────────────
define('MAX_UPLOAD_SIZE',  10 * 1024 * 1024); // 10 MB
define('ALLOWED_TYPES',    ['jpg','jpeg','png','gif','pdf','doc','docx','xls','xlsx','txt','log','zip']);

// ── Pagination ────────────────────────────────────────────────
define('PER_PAGE', 15);

// ── Timezone ──────────────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');

// ── Error Reporting ───────────────────────────────────────────
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ── Auto-loader for includes ──────────────────────────────────
spl_autoload_register(function ($class) {
    $paths = [MODELS_PATH, CONTROLLERS, INCLUDES];
    foreach ($paths as $path) {
        $file = $path . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
