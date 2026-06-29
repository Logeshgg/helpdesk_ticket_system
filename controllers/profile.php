<?php
require_login();
require_once MODELS_PATH . '/UserModel.php';

$userId = current_user_id();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $first = post('first_name');
    $last  = post('last_name');
    $phone = post('phone');

    if (!$first || !$last) $errors[] = 'Name is required.';

    if (empty($errors)) {
        UserModel::updateProfile($userId, ['first_name'=>$first,'last_name'=>$last,'phone'=>$phone]);

        // Profile pic upload
        if (!empty($_FILES['profile_pic']['name'])) {
            $uploaded = handle_upload($_FILES['profile_pic'], 'profiles');
            if ($uploaded) UserModel::updateProfilePic($userId, basename($uploaded['stored_name']));
            else $errors[] = 'Invalid file. JPG/PNG only.';
        }

        if (empty($errors)) {
            $_SESSION['user_name'] = $first . ' ' . $last;
            audit_log($userId,'PROFILE_UPDATED','users',$userId);
            set_flash('success','Profile updated.'); redirect(url('profile'));
        }
    }
}

$user      = UserModel::findById($userId);
$pageTitle = 'My Profile'; $view = 'profile.php';
require VIEWS_PATH . '/partials/layout.php';
