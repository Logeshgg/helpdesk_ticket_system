<?php require VIEWS_PATH . '/partials/head.php'; ?>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-logo"><i class="bi bi-key"></i></div>
            <h1 class="auth-title">Reset Password</h1>
            <p class="auth-subtitle">Enter your email to receive reset instructions</p>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success text-center">
            <i class="bi bi-check-circle-fill me-2"></i>
            If that email is registered, you'll receive reset instructions shortly.
        </div>
        <a href="<?= url('login') ?>" class="btn btn-outline-primary w-100">Back to Login</a>
        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= e($errors[0]) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('forgot_password') ?>">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="you@company.com" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-send me-2"></i>Send Reset Link
            </button>
        </form>
        <p class="text-center mt-3 small text-muted mb-0">
            <a href="<?= url('login') ?>">← Back to Login</a>
        </p>
        <?php endif; ?>
    </div>
</div>
</body></html>
