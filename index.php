<?php
/**
 * ============================================================
 * IT Helpdesk Ticket Management System
 * Front Controller — routes all page requests
 * ============================================================
 */

require_once __DIR__ . '/includes/init.php';

// ── Route Map ─────────────────────────────────────────────────
// Maps ?page=xxx to controller file + (optional) role restriction
$routes = [
    // Public
    'login'             => ['file' => 'auth/login.php',          'roles' => []],
    'register'          => ['file' => 'auth/register.php',       'roles' => []],
    'forgot_password'   => ['file' => 'auth/forgot_password.php','roles' => []],
    'logout'            => ['file' => 'auth/logout.php',         'roles' => []],

    // Shared (any logged in role)
    'dashboard'         => ['file' => 'dashboard.php',           'roles' => ['admin','agent','user']],
    'profile'           => ['file' => 'profile.php',             'roles' => ['admin','agent','user']],
    'change_password'   => ['file' => 'change_password.php',     'roles' => ['admin','agent','user']],

    // Tickets
    'tickets'           => ['file' => 'tickets/list.php',        'roles' => ['admin','agent','user']],
    'ticket_create'     => ['file' => 'tickets/create.php',      'roles' => ['user']],
    'ticket_view'       => ['file' => 'tickets/view.php',        'roles' => ['admin','agent','user']],
    'ticket_edit'       => ['file' => 'tickets/edit.php',        'roles' => ['admin']],
    'ticket_assign'     => ['file' => 'tickets/assign.php',      'roles' => ['admin']],
    'ticket_reply'      => ['file' => 'tickets/reply.php',       'roles' => ['admin','agent','user']],
    'ticket_close'      => ['file' => 'tickets/close.php',       'roles' => ['admin','agent','user']],
    'ticket_reopen'     => ['file' => 'tickets/reopen.php',      'roles' => ['user']],

    // Admin
    'admin_users'       => ['file' => 'admin/users.php',         'roles' => ['admin']],
    'admin_agents'      => ['file' => 'admin/agents.php',        'roles' => ['admin']],
    'admin_departments' => ['file' => 'admin/departments.php',   'roles' => ['admin']],
    'admin_categories'  => ['file' => 'admin/categories.php',    'roles' => ['admin']],
    'admin_priorities'  => ['file' => 'admin/priorities.php',    'roles' => ['admin']],
    'admin_statuses'    => ['file' => 'admin/statuses.php',      'roles' => ['admin']],
    'admin_settings'    => ['file' => 'admin/settings.php',      'roles' => ['admin']],
    'admin_audit_logs'  => ['file' => 'admin/audit_logs.php',    'roles' => ['admin']],
    'admin_login_logs'  => ['file' => 'admin/login_logs.php',    'roles' => ['admin']],

    // Reports
    'reports'           => ['file' => 'reports/index.php',       'roles' => ['admin']],
    'report_agent'      => ['file' => 'reports/agent.php',       'roles' => ['admin']],
    'report_department' => ['file' => 'reports/department.php',  'roles' => ['admin']],
    'report_monthly'    => ['file' => 'reports/monthly.php',     'roles' => ['admin']],
    'report_sla'        => ['file' => 'reports/sla.php',         'roles' => ['admin']],

    // AJAX endpoints
    'ajax_tickets'      => ['file' => 'ajax/tickets.php',        'roles' => ['admin','agent','user']],
    'ajax_agents'       => ['file' => 'ajax/agents.php',         'roles' => ['admin']],
    'ajax_dashboard'    => ['file' => 'ajax/dashboard.php',      'roles' => ['admin']],
];

// ── Resolve Page ──────────────────────────────────────────────
$page = get_param('page', 'login');

// Default redirect for logged-in users hitting login page
if ($page === 'login' && is_logged_in()) {
    redirect(url('dashboard'));
}

// Not logged in → redirect to login (except public routes)
$public = ['login', 'register', 'forgot_password'];
if (!in_array($page, $public, true) && !is_logged_in()) {
    redirect(url('login'));
}

// Unknown route
if (!isset($routes[$page])) {
    include VIEWS_PATH . '/errors/404.php';
    exit;
}

$route = $routes[$page];

// Role check
if (!empty($route['roles']) && !has_role(...$route['roles'])) {
    include VIEWS_PATH . '/errors/403.php';
    exit;
}

// Load controller
$controllerFile = CONTROLLERS . '/' . $route['file'];
if (!file_exists($controllerFile)) {
    include VIEWS_PATH . '/errors/404.php';
    exit;
}

require_once $controllerFile;
