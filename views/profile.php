<div class="page-header"><h1 class="page-title"><i class="bi bi-person-circle me-2"></i>My Profile</h1></div>
<?php if (!empty($errors)): ?><div class="alert alert-danger"><?= e(implode(' ',$errors)) ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <?php if (!empty($user['profile_pic']) && file_exists(UPLOADS_PATH.'/profiles/'.$user['profile_pic'])): ?>
            <img src="<?= UPLOADS_URL ?>/profiles/<?= e($user['profile_pic']) ?>" class="rounded-circle mb-3" width="100" height="100" alt="Avatar" style="object-fit:cover">
            <?php else: ?>
            <div class="avatar-initials mx-auto mb-3" style="width:80px;height:80px;font-size:1.5rem">
                <?= strtoupper(substr($user['first_name'],0,1).substr($user['last_name'],0,1)) ?>
            </div>
            <?php endif; ?>
            <h5 class="fw-bold"><?= e($user['first_name'].' '.$user['last_name']) ?></h5>
            <p class="text-muted small mb-1"><?= e($user['email']) ?></p>
            <span class="badge bg-primary text-capitalize"><?= e($user['role']) ?></span>
            <?php if ($user['department_name']): ?>
            <p class="text-muted small mt-2"><?= e($user['department_name']) ?></p>
            <?php endif; ?>
            <hr>
            <p class="small text-muted mb-0">Member since <?= fmt_date($user['created_at'],'M Y') ?></p>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <form method="POST" action="<?= url('profile') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" value="<?= e($user['first_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" value="<?= e($user['last_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= e($user['phone']??'') ?>"></div>
                        <div class="col-12"><label class="form-label">Profile Picture <small class="text-muted">(JPG/PNG, max 2MB)</small></label>
                            <input type="file" name="profile_pic" class="form-control" accept=".jpg,.jpeg,.png"></div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
