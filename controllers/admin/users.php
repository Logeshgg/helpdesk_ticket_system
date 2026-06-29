<?php
/**
 * Admin: Manage Users
 */
require_login();
require_role('admin');
require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/Models.php';

$action = get_param('action');
$userId = current_user_id();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = post('action');

    if ($act === 'create') {
        $errors = [];
        if (!post('first_name') || !post('last_name')) $errors[] = 'Name required.';
        if (!valid_email(post('email')))                $errors[] = 'Valid email required.';
        if (strlen(post('password')) < 8)               $errors[] = 'Password min 8 chars.';
        if (UserModel::emailExists(post('email')))      $errors[] = 'Email already exists.';

        if (empty($errors)) {
            $newId = UserModel::create([
                'employee_id'   => post('employee_id'),
                'first_name'    => post('first_name'),
                'last_name'     => post('last_name'),
                'email'         => post('email'),
                'phone'         => post('phone'),
                'password'      => post('password'),
                'role'          => post('role'),
                'department_id' => post('department_id') ?: null,
            ]);
            audit_log($userId, 'USER_CREATED', 'users', $newId);
            set_flash('success', 'User created successfully.');
        } else {
            set_flash('danger', implode(' ', $errors));
        }
        redirect(url('admin_users'));
    }

    if ($act === 'toggle') {
        $id = (int)post('id');
        if ($id !== $userId) { // Can't deactivate yourself
            UserModel::toggleActive($id);
            audit_log($userId, 'USER_TOGGLE', 'users', $id);
        }
        redirect(url('admin_users'));
    }

    if ($act === 'delete') {
        $id = (int)post('id');
        if ($id !== $userId) {
            UserModel::delete($id);
            audit_log($userId, 'USER_DELETED', 'users', $id);
            set_flash('success', 'User deleted.');
        }
        redirect(url('admin_users'));
    }
}

$filters = [];
if (get_param('role'))   $filters['role']   = get_param('role');
if (get_param('search')) $filters['search'] = get_param('search');

$pageNo  = max(1, (int)get_param('page_no', 1));
$total   = UserModel::countAll($filters);
$pag     = paginate($total, PER_PAGE, $pageNo);
$users   = UserModel::getAll($filters, PER_PAGE, $pag['offset']);
$departments = DepartmentModel::getAll(true);

$baseUrl = url('admin_users') . '&' . http_build_query(array_filter([
    'role'   => get_param('role'),
    'search' => get_param('search'),
]));

$pageTitle = 'Manage Users';
$view      = 'admin/users.php';
require VIEWS_PATH . '/partials/layout.php';
