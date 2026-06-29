<?php
// Admin: Categories Controller
require_login(); require_role('admin');
require_once MODELS_PATH . '/Models.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $act = post('action'); $id = (int)post('id');
    if ($act === 'create') {
        CategoryModel::create(['name'=>post('name'),'department_id'=>post('department_id'),'description'=>post('description')]);
        set_flash('success','Category created.');
    }
    if ($act === 'update') {
        CategoryModel::update($id,['name'=>post('name'),'department_id'=>post('department_id'),'description'=>post('description'),'is_active'=>(int)post('is_active')]);
        set_flash('success','Category updated.');
    }
    if ($act === 'delete') { CategoryModel::delete($id); set_flash('success','Deleted.'); }
    redirect(url('admin_categories'));
}
$categories  = CategoryModel::getAll();
$departments = DepartmentModel::getAll(true);
$pageTitle = 'Categories'; $view = 'admin/categories.php';
require VIEWS_PATH . '/partials/layout.php';
