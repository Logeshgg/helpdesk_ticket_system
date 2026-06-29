<?php
/**
 * Admin: Manage Agents (filtered view of users with role=agent)
 */
require_login(); require_role('admin');
require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/Models.php';

// Reuse user controller logic, just pre-filter role=agent
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = post('action');
    if ($act === 'create') {
        $errors = [];
        if (!post('first_name')||!post('last_name')) $errors[]='Name required.';
        if (!valid_email(post('email')))              $errors[]='Valid email required.';
        if (strlen(post('password'))<8)               $errors[]='Password min 8 chars.';
        if (UserModel::emailExists(post('email')))    $errors[]='Email already exists.';
        if (empty($errors)) {
            UserModel::create([
                'employee_id'   => post('employee_id'),
                'first_name'    => post('first_name'),
                'last_name'     => post('last_name'),
                'email'         => post('email'),
                'phone'         => post('phone'),
                'password'      => post('password'),
                'role'          => 'agent',
                'department_id' => post('department_id') ?: null,
            ]);
            set_flash('success','Agent created.');
        } else set_flash('danger', implode(' ',$errors));
        redirect(url('admin_agents'));
    }
    if ($act === 'toggle') { UserModel::toggleActive((int)post('id')); redirect(url('admin_agents')); }
}

$filters = ['role' => 'agent'];
if (get_param('search')) $filters['search'] = get_param('search');
$pageNo = max(1,(int)get_param('page_no',1));
$total  = UserModel::countAll($filters);
$pag    = paginate($total,PER_PAGE,$pageNo);
$agents = UserModel::getAll($filters,PER_PAGE,$pag['offset']);
$departments = DepartmentModel::getAll(true);

$pageTitle = 'Manage Agents'; $view = 'admin/agents.php';
require VIEWS_PATH . '/partials/layout.php';
