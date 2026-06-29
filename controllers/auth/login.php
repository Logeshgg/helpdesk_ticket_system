<?php
/**
 * ============================================================
 * Login Controller
 * ============================================================
 */

require_once MODELS_PATH . '/UserModel.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!verify_csrf()) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $email    = post('email');
        $password = post('password');

        if (!$email || !$password) {
            $errors[] = 'Email and password are required.';
        } elseif (!valid_email($email)) {
            $errors[] = 'Enter a valid email address.';
        } else {
            $user = UserModel::findByEmail($email);

            if ($user && $user['is_active'] && UserModel::verifyPassword($password, $user['password'])) {
                // ── Successful login ──────────────────────────
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_role']  = $user['role'];
                $_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];

                UserModel::updateLastLogin($user['id']);
                UserModel::logLogin($email, 'success', $user['id']);
                audit_log($user['id'], 'LOGIN');

                set_flash('success', 'Welcome back, ' . $user['first_name'] . '!');
                redirect(url('dashboard'));
            } else {
                // ── Failed login ──────────────────────────────
                UserModel::logLogin($email, 'failed');
                if ($user && !$user['is_active']) {
                    $errors[] = 'Your account is inactive. Please contact admin.';
                } else {
                    $errors[] = 'Invalid email or password.';
                }
            }
        }
    }
}

// ── Render View ───────────────────────────────────────────────
$pageTitle = 'Login';
require VIEWS_PATH . '/auth/login.php';
