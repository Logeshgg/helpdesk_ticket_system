<?php
require_login(); require_role('admin');
require_once MODELS_PATH . '/Models.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $keys = ['site_name','site_email','company_name','tickets_per_page','auto_close_days','timezone','smtp_host','smtp_port','smtp_user'];
    foreach ($keys as $key) {
        SettingsModel::set($key, post($key));
    }
    audit_log(current_user_id(),'SETTINGS_UPDATED');
    set_flash('success','Settings saved.'); redirect(url('admin_settings'));
}
$settings  = SettingsModel::getAll();
$pageTitle = 'System Settings'; $view = 'admin/settings.php';
require VIEWS_PATH . '/partials/layout.php';
