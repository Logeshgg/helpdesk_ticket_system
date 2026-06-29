<?php
/**
 * Admin: Departments Controller
 */
require_login();
require_role('admin');
require_once MODELS_PATH . '/Models.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = post('action');
    $id  = (int)post('id');

    if ($act === 'create') {
        if (!post('name')) { set_flash('danger','Name required.'); redirect(url('admin_departments')); }
        DepartmentModel::create(['name'=>post('name'),'description'=>post('description')]);
        audit_log(current_user_id(),'DEPT_CREATED','departments');
        set_flash('success','Department created.');
    }
    if ($act === 'update') {
        DepartmentModel::update($id,[
            'name'=>post('name'), 'description'=>post('description'), 'is_active'=>(int)post('is_active')
        ]);
        set_flash('success','Department updated.');
    }
    if ($act === 'delete') {
        DepartmentModel::delete($id);
        set_flash('success','Department deleted.');
    }
    redirect(url('admin_departments'));
}

$departments = DepartmentModel::getAll();
$pageTitle   = 'Departments';
$view        = 'admin/departments.php';
require VIEWS_PATH . '/partials/layout.php';
