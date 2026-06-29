<div class="page-header"><h1 class="page-title"><i class="bi bi-key me-2"></i>Change Password</h1></div>
<?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="row"><div class="col-md-5">
    <div class="card"><div class="card-header">Update Password</div><div class="card-body">
        <form method="POST" action="<?= url('change_password') ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Current Password *</label>
                <input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">New Password *</label>
                <input type="password" name="new_password" class="form-control" required></div>
            <div class="mb-4"><label class="form-label">Confirm New Password *</label>
                <input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-shield-check me-2"></i>Update Password</button>
        </form>
    </div></div>
</div></div>
