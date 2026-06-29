<?php
require_login(); require_role('admin');
$fromDate = get_param('from', date('Y-m-01'));
$toDate   = get_param('to',   date('Y-m-d'));
$data     = Database::fetchAll(
    "SELECT u.id, CONCAT(u.first_name,' ',u.last_name) AS agent, u.email,
            COUNT(t.id) AS total,
            SUM(CASE WHEN t.status_id=5 THEN 1 ELSE 0 END) AS resolved,
            SUM(CASE WHEN t.status_id=6 THEN 1 ELSE 0 END) AS closed,
            SUM(CASE WHEN t.sla_breached=1 THEN 1 ELSE 0 END) AS sla_breached,
            AVG(CASE WHEN t.resolved_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR,t.created_at,t.resolved_at) ELSE NULL END) AS avg_hrs
     FROM users u LEFT JOIN tickets t ON t.assigned_to=u.id
       AND DATE(t.created_at) BETWEEN ? AND ?
     WHERE u.role='agent' AND u.is_active=1
     GROUP BY u.id ORDER BY resolved DESC",
    [$fromDate, $toDate]
);
$pageTitle = 'Agent Report'; $view = 'reports/agent.php';
require VIEWS_PATH . '/partials/layout.php';
