<?php require VIEWS_PATH . '/partials/head.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:500px">
        <div class="text-center mb-4">
            <div class="auth-logo"><i class="bi bi-person-plus"></i></div>
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Register to raise support tickets</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('register') ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control"
                           value="<?= e(post('first_name')) ?>" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control"
                           value="<?= e(post('last_name')) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e(post('email')) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?= e(post('phone')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Password * <small class="text-muted">(min 8 chars)</small></label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password *</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-person-check me-2"></i>Create Account
            </button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            Already have an account? <a href="<?= url('login') ?>">Sign in</a>
        </p>
    </div>
</div>
</body></html>
