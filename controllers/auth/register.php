<?php
/**
 * ============================================================
 * Register Controller (Users only — agents/admins created by admin)
 * ============================================================
 */

require_once MODELS_PATH . '/UserModel.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $errors[] = 'Invalid request token.';
    } else {
        $firstName = post('first_name');
        $lastName  = post('last_name');
        $email     = post('email');
        $phone     = post('phone');
        $password  = post('password');
        $confirm   = post('confirm_password');

        // Validate
        if (!$firstName || !$lastName) $errors[] = 'First and last name are required.';
        if (!valid_email($email))       $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8)      $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm)     $errors[] = 'Passwords do not match.';
        if (UserModel::emailExists($email)) $errors[] = 'Email already registered. Please login.';

        if (empty($errors)) {
            UserModel::create([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $email,
                'phone'      => $phone,
                'password'   => $password,
                'role'       => 'user',
            ]);

            set_flash('success', 'Account created! Please login.');
            redirect(url('login'));
        }
    }
}

$pageTitle = 'Register';
require VIEWS_PATH . '/auth/register.php';
