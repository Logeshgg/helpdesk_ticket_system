<?php
/**
 * ============================================================
 * Dashboard Controller
 * ============================================================
 */
require_login();
require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/Models.php';

$role   = current_role();
$userId = current_user_id();

// ── Stats ─────────────────────────────────────────────────────
$counts = TicketModel::getDashboardCounts($userId, $role);

// ── Charts (admin only) ───────────────────────────────────────
$statusChart = [];
$deptChart   = [];
$trendData   = [];

if ($role === 'admin') {
    $statusChart = TicketModel::getStatusChartData();
    $deptChart   = TicketModel::getDeptChartData();
    $trendData   = TicketModel::getTrendData();
}

// ── Recent Tickets ────────────────────────────────────────────
$recentFilters = [];
if ($role === 'user')  $recentFilters['created_by']  = $userId;
if ($role === 'agent') $recentFilters['assigned_to'] = $userId;

$recentTickets = TicketModel::getAll($recentFilters, 5, 0);

// ── Agent performance (admin dashboard) ──────────────────────
$agentPerf = [];
if ($role === 'admin') {
    $agentPerf = Database::fetchAll(
        "SELECT u.first_name, u.last_name,
                COUNT(t.id) AS total,
                SUM(CASE WHEN t.status_id = 5 THEN 1 ELSE 0 END) AS resolved,
                SUM(CASE WHEN t.sla_breached = 1 THEN 1 ELSE 0 END) AS breached
         FROM users u
         LEFT JOIN tickets t ON t.assigned_to = u.id
         WHERE u.role = 'agent' AND u.is_active = 1
         GROUP BY u.id ORDER BY resolved DESC LIMIT 5"
    );
}

$pageTitle = 'Dashboard';
$view      = 'dashboard.php';
require VIEWS_PATH . '/partials/layout.php';
