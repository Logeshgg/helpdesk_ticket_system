<?php
/**
 * Tickets List Controller
 */
require_login();
require_once MODELS_PATH . '/TicketModel.php';
require_once MODELS_PATH . '/Models.php';

$role   = current_role();
$userId = current_user_id();

// Build filters
$filters = [];
if ($role === 'user')  $filters['created_by']  = $userId;
if ($role === 'agent') $filters['assigned_to'] = $userId;

if (get_param('status_id'))     $filters['status_id']     = (int)get_param('status_id');
if (get_param('priority_id'))   $filters['priority_id']   = (int)get_param('priority_id');
if (get_param('department_id')) $filters['department_id'] = (int)get_param('department_id');
if (get_param('search'))        $filters['search']        = get_param('search');
if (get_param('date_from'))     $filters['date_from']     = get_param('date_from');
if (get_param('date_to'))       $filters['date_to']       = get_param('date_to');
if (get_param('sla_breached'))  $filters['sla_breached']  = 1;

$pageNo  = max(1, (int)get_param('page_no', 1));
$total   = TicketModel::countAll($filters);
$pag     = paginate($total, PER_PAGE, $pageNo);
$tickets = TicketModel::getAll($filters, PER_PAGE, $pag['offset']);

$statuses    = StatusModel::getAll();
$priorities  = PriorityModel::getAll();
$departments = DepartmentModel::getAll(true);

// Build base URL for pagination (preserve filters)
$baseUrl = url('tickets') . '&' . http_build_query(array_filter([
    'status_id'     => get_param('status_id'),
    'priority_id'   => get_param('priority_id'),
    'department_id' => get_param('department_id'),
    'search'        => get_param('search'),
    'date_from'     => get_param('date_from'),
    'date_to'       => get_param('date_to'),
    'sla_breached'  => get_param('sla_breached'),
]));

$pageTitle = 'Tickets';
$view      = 'tickets/list.php';
require VIEWS_PATH . '/partials/layout.php';
