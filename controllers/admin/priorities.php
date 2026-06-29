<?php
// Admin: Priorities Controller
require_login(); require_role('admin');
require_once MODELS_PATH . '/Models.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    PriorityModel::update((int)post('id'),['name'=>post('name'),'sla_hours'=>(int)post('sla_hours'),'color_code'=>post('color_code'),'is_active'=>(int)post('is_active')]);
    set_flash('success','Priority updated.'); redirect(url('admin_priorities'));
}
$priorities = PriorityModel::getAll();
$pageTitle  = 'Priorities'; $view = 'admin/priorities.php';
require VIEWS_PATH . '/partials/layout.php';
