<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-headset me-2"></i>Manage Agents</h1>
        <div class="page-subtitle"><?= $total ?> agent(s)</div>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAgentModal">
        <i class="bi bi-person-plus me-1"></i>Add Agent
    </button>
</div>

<div class="filter-bar">
    <form method="GET" action="<?= url('admin_agents') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search name or email" value="<?= e(get_param('search')) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
                <a href="<?= url('admin_agents') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Agent</th><th>Email</th><th>Department</th>
                        <th>Status</th><th>Last Login</th><th>Tickets</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($agents as $a):
                    $ticketCount = (int)(Database::fetchOne(
                        "SELECT COUNT(*) AS c FROM tickets WHERE assigned_to=?",[$a['id']]
                    )['c']??0);
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-initials" style="width:36px;height:36px;font-size:0.75rem">
                                <?= strtoupper(substr($a['first_name'],0,1).substr($a['last_name'],0,1)) ?>
                            </div>
                            <div>
                                <strong><?= e($a['first_name'].' '.$a['last_name']) ?></strong>
                                <?php if ($a['employee_id']): ?>
                                <br><small class="text-muted"><?= e($a['employee_id']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><?= e($a['email']) ?></td>
                    <td><small><?= $a['department_name'] ? e($a['department_name']) : '—' ?></small></td>
                    <td>
                        <span class="badge bg-<?= $a['is_active']?'success':'danger' ?>">
                            <?= $a['is_active']?'Active':'Inactive' ?>
                        </span>
                    </td>
                    <td><small class="text-muted"><?= $a['last_login'] ? time_ago($a['last_login']) : 'Never' ?></small></td>
                    <td><span class="badge bg-primary"><?= $ticketCount ?></span></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-<?= $a['is_active']?'warning':'success' ?>">
                                <i class="bi bi-<?= $a['is_active']?'pause':'play' ?>-circle"></i>
                                <?= $a['is_active']?'Deactivate':'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="p-3"><?php render_pagination($pag, url('admin_agents')); ?></div>
    </div>
</div>

<!-- Add Agent Modal -->
<div class="modal fade" id="addAgentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Add New Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= url('admin_agents') ?>">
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
                        <div class="col-12">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Select Department --</option>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Create Agent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
