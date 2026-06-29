<?php
/**
 * ============================================================
 * Session Manager
 * ============================================================
 */

// Configure session before starting
ini_set('session.name',             SESSION_NAME);
ini_set('session.gc_maxlifetime',   SESSION_LIFETIME);
ini_set('session.cookie_lifetime',  0);          // until browser closes
ini_set('session.cookie_httponly',  1);          // no JS access
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode',  1);

// Use secure cookies on HTTPS
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', 1);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Session Fixation Protection ───────────────────────────────
// Regenerate session ID every 30 minutes
if (!isset($_SESSION['_last_regenerate'])) {
    session_regenerate_id(true);
    $_SESSION['_last_regenerate'] = time();
} elseif (time() - $_SESSION['_last_regenerate'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['_last_regenerate'] = time();
}

/**
 * Destroy session completely (logout)
 */
function destroy_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}
