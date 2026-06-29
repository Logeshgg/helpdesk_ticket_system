<?php require VIEWS_PATH . '/partials/head.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="text-center mb-4">
            <div class="auth-logo"><i class="bi bi-headset"></i></div>
            <h1 class="auth-title">IT Helpdesk</h1>
            <p class="auth-subtitle">Sign in to your account</p>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-sm">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= e($errors[0]) ?>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="<?= url('login') ?>" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                           placeholder="you@company.com"
                           value="<?= e(post('email')) ?>"
                           required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control" placeholder="Enter password" required>
                    <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePwd()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
                <a href="<?= url('forgot_password') ?>" class="small text-primary">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center text-muted small mb-0">
            Don't have an account?
            <a href="<?= url('register') ?>">Register here</a>
        </p>

        <!-- Demo credentials -->
        <div class="mt-3 p-3 bg-light rounded small text-muted">
            <strong>Demo Credentials:</strong><br>
            <b>Admin:</b> admin@helpdesk.com / password<br>
            <b>Agent:</b> ravi@helpdesk.com / password<br>
            <b>User:</b>  logesh@example.com / password
        </div>
    </div>
</div>

<script>
function togglePwd() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body></html>
