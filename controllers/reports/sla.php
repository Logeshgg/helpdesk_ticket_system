<?php
require_login(); require_role('admin');
require_once MODELS_PATH . '/TicketModel.php';
$fromDate = get_param('from', date('Y-m-01'));
$toDate   = get_param('to',   date('Y-m-d'));
$data     = TicketModel::getSlaReport($fromDate, $toDate);
$total    = count($data);
$breached = count(array_filter($data, fn($r) => $r['sla_breached']));
$pageTitle = 'SLA Report'; $view = 'reports/sla.php';
require VIEWS_PATH . '/partials/layout.php';
