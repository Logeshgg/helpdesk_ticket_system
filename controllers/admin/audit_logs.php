<?php
require_login(); require_role('admin');
$pageNo  = max(1,(int)get_param('page_no',1));
$perPage = 20;
$total   = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM audit_logs")['c']??0);
$pag     = paginate($total,$perPage,$pageNo);
$logs    = Database::fetchAll(
    "SELECT al.*, CONCAT(u.first_name,' ',u.last_name) AS user_name
     FROM audit_logs al LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.created_at DESC LIMIT ? OFFSET ?",
    [$perPage,$pag['offset']]
);
$pageTitle = 'Audit Logs'; $view = 'admin/audit_logs.php';
require VIEWS_PATH . '/partials/layout.php';
