<?php
require_login();
require_once MODELS_PATH . '/UserModel.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $current = post('current_password');
    $new     = post('new_password');
    $confirm = post('confirm_password');
    $user    = UserModel::findById(current_user_id());
    if (!UserModel::verifyPassword($current, $user['password'])) $errors[] = 'Current password is incorrect.';
    if (strlen($new) < 8)   $errors[] = 'New password must be at least 8 characters.';
    if ($new !== $confirm)   $errors[] = 'New passwords do not match.';
    if (empty($errors)) {
        UserModel::updatePassword(current_user_id(), $new);
        audit_log(current_user_id(),'PASSWORD_CHANGED','users',current_user_id());
        set_flash('success','Password changed successfully.'); redirect(url('change_password'));
    }
}
$pageTitle = 'Change Password'; $view = 'change_password.php';
require VIEWS_PATH . '/partials/layout.php';
