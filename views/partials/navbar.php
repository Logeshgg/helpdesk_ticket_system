<?php $user = UserModel::findById(current_user_id()); ?>

<nav class="navbar navbar-expand-lg navbar-dark top-navbar">
    <!-- Toggle sidebar on mobile -->
    <button class="btn btn-link text-white me-3" id="sidebarToggle">
        <i class="bi bi-list fs-4"></i>
    </button>

    <span class="navbar-brand fw-semibold d-none d-md-inline">
        <?= e($pageTitle ?? APP_NAME) ?>
    </span>

    <div class="ms-auto d-flex align-items-center gap-3">

        <!-- SLA Alert badge -->
        <?php
        $breached = (int)(Database::fetchOne(
            "SELECT COUNT(*) AS c FROM tickets WHERE sla_breached=1 AND status_id NOT IN (5,6)"
        )['c'] ?? 0);
        if ($breached && has_role('admin','agent')): ?>
        <a href="<?= url('report_sla') ?>" class="btn btn-sm btn-danger position-relative" title="SLA Breached">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                <?= $breached ?>
            </span>
        </a>
        <?php endif; ?>

        <!-- User dropdown -->
        <div class="dropdown">
            <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown">
                <?php if (!empty($user['profile_pic']) && file_exists(UPLOADS_PATH . '/profiles/' . $user['profile_pic'])): ?>
                    <img src="<?= UPLOADS_URL ?>/profiles/<?= e($user['profile_pic']) ?>"
                         class="rounded-circle" width="32" height="32" alt="Avatar">
                <?php else: ?>
                    <div class="avatar-initials">
                        <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <span class="d-none d-md-inline"><?= e($user['first_name']) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li class="dropdown-header">
                    <strong><?= e($user['first_name'] . ' ' . $user['last_name']) ?></strong><br>
                    <small class="text-muted text-capitalize"><?= e($user['role']) ?></small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= url('profile') ?>">
                    <i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="<?= url('change_password') ?>">
                    <i class="bi bi-key me-2"></i>Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>">
                    <i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
