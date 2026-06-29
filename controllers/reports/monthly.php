<?php
require_login(); require_role('admin');
$year = (int)get_param('year', date('Y'));
$data = Database::fetchAll(
    "SELECT MONTH(created_at) AS m, MONTHNAME(created_at) AS month_name,
            COUNT(*) AS total,
            SUM(CASE WHEN status_id IN (5,6) THEN 1 ELSE 0 END) AS resolved,
            SUM(CASE WHEN sla_breached=1 THEN 1 ELSE 0 END) AS breached
     FROM tickets WHERE YEAR(created_at)=? GROUP BY MONTH(created_at) ORDER BY m",
    [$year]
);
$pageTitle = 'Monthly Report'; $view = 'reports/monthly.php';
require VIEWS_PATH . '/partials/layout.php';
