<?php
require_login(); require_role('admin');
require_once MODELS_PATH . '/Models.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    StatusModel::update((int)post('id'),['name'=>post('name'),'color_code'=>post('color_code'),'is_active'=>(int)post('is_active')]);
    set_flash('success','Status updated.'); redirect(url('admin_statuses'));
}
$statuses  = StatusModel::getAll();
$pageTitle = 'Statuses'; $view = 'admin/statuses.php';
require VIEWS_PATH . '/partials/layout.php';
