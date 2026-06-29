<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-people me-2"></i>Manage Users</h1>
        <div class="page-subtitle"><?= $total ?> user(s) total</div>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="bi bi-person-plus me-1"></i>Add User
    </button>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" action="<?= url('admin_users') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search name or email" value="<?= e(get_param('search')) ?>">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="admin"  <?= get_param('role')=='admin'  ? 'selected':'' ?>>Admin</option>
                    <option value="agent"  <?= get_param('role')=='agent'  ? 'selected':'' ?>>Agent</option>
                    <option value="user"   <?= get_param('role')=='user'   ? 'selected':'' ?>>User</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
                <a href="<?= url('admin_users') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th><th>Email</th><th>Role</th><th>Department</th>
                        <th>Status</th><th>Last Login</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <strong><?= e($u['first_name'] . ' ' . $u['last_name']) ?></strong>
                        <?php if ($u['employee_id']): ?>
                        <br><small class="text-muted"><?= e($u['employee_id']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge bg-<?= $u['role']==='admin'?'danger':($u['role']==='agent'?'primary':'secondary') ?> text-capitalize"><?= e($u['role']) ?></span></td>
                    <td><small><?= $u['department_name'] ? e($u['department_name']) : '—' ?></small></td>
                    <td>
                        <span class="badge bg-<?= $u['is_active'] ? 'success':'danger' ?>">
                            <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td><small class="text-muted"><?= $u['last_login'] ? time_ago($u['last_login']) : 'Never' ?></small></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-<?= $u['is_active']?'warning':'success' ?>"
                                    <?= $u['id'] == current_user_id() ? 'disabled' : '' ?>
                                    title="<?= $u['is_active']?'Deactivate':'Activate' ?>">
                                <i class="bi bi-<?= $u['is_active']?'pause':'play' ?>-circle"></i>
                            </button>
                        </form>
                        <?php if ($u['id'] != current_user_id()): ?>
                        <form method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this user permanently?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="p-3"><?php render_pagination($pag, $baseUrl); ?></div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= url('admin_users') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Role *</label>
                            <select name="role" class="form-select" required>
                                <option value="user">User</option>
                                <option value="agent">Agent</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">None</option>
                                <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Min 8 characters" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
