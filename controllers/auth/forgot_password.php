<?php
/**
 * Forgot Password Controller (Dummy — shows reset instructions)
 */
require_once MODELS_PATH . '/UserModel.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid request.';
    } else {
        $email = post('email');
        if (!valid_email($email)) {
            $errors[] = 'Please enter a valid email.';
        } else {
            $user = UserModel::findByEmail($email);
            if ($user) {
                // In production: generate token, send email
                // For demo: queue a dummy notification
                queue_email(
                    $user['email'],
                    $user['first_name'],
                    'Password Reset - IT Helpdesk',
                    'Click the link to reset your password: ' . APP_URL . '/reset?token=DEMO_TOKEN'
                );
            }
            // Always show success (don't reveal if email exists)
            $success = true;
        }
    }
}

$pageTitle = 'Forgot Password';
require VIEWS_PATH . '/auth/forgot_password.php';
