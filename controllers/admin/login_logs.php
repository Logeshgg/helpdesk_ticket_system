<?php
require_login(); require_role('admin');
$pageNo  = max(1,(int)get_param('page_no',1));
$perPage = 20;
$total   = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM login_logs")['c']??0);
$pag     = paginate($total,$perPage,$pageNo);
$logs    = Database::fetchAll("SELECT * FROM login_logs ORDER BY created_at DESC LIMIT ? OFFSET ?",[$perPage,$pag['offset']]);
$pageTitle = 'Login Logs'; $view = 'admin/login_logs.php';
require VIEWS_PATH . '/partials/layout.php';
