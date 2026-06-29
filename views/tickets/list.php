<?php $role = current_role(); ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-ticket-detailed me-2"></i>
            <?= $role === 'user' ? 'My Tickets' : ($role === 'agent' ? 'Assigned Tickets' : 'All Tickets') ?>
        </h1>
        <div class="page-subtitle"><?= $pag['total'] ?> ticket(s) found</div>
    </div>
    <?php if ($role === 'user'): ?>
    <a href="<?= url('ticket_create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>New Ticket
    </a>
    <?php endif; ?>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" action="<?= url('tickets') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search ticket # or subject"
                       value="<?= e(get_param('search')) ?>">
            </div>
            <div class="col-md-2">
                <select name="status_id" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= get_param('status_id') == $s['id'] ? 'selected' : '' ?>>
                        <?= e($s['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority_id" class="form-select form-select-sm">
                    <option value="">All Priority</option>
                    <?php foreach ($priorities as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= get_param('priority_id') == $p['id'] ? 'selected' : '' ?>>
                        <?= e($p['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($role === 'admin'): ?>
            <div class="col-md-2">
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">All Dept</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= get_param('department_id') == $d['id'] ? 'selected' : '' ?>>
                        <?= e($d['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-1">
                <select name="sla_breached" class="form-select form-select-sm">
                    <option value="">SLA</option>
                    <option value="1" <?= get_param('sla_breached') ? 'selected' : '' ?>>Breached</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i>
                </button>
                <a href="<?= url('tickets') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Tickets Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tickets)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>No tickets found.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Subject</th>
                        <th>Dept</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <?php if ($role !== 'user'): ?><th>Raised By</th><?php endif; ?>
                        <?php if ($role === 'admin'): ?><th>Agent</th><?php endif; ?>
                        <th>SLA</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tickets as $t): ?>
                <tr class="priority-<?= strtolower(e($t['priority_name'])) ?> <?= $t['sla_breached'] ? 'sla-breached' : '' ?>">
                    <td>
                        <a href="<?= url('ticket_view', ['id' => $t['id']]) ?>"
                           class="fw-semibold text-primary text-decoration-none">
                            <?= e($t['ticket_number']) ?>
                        </a>
                        <?php if ($t['sla_breached']): ?>
                        <br><span class="badge bg-danger" style="font-size:0.65rem">SLA!</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= url('ticket_view', ['id' => $t['id']]) ?>"
                           class="text-dark text-decoration-none">
                            <span class="text-truncate d-inline-block" style="max-width:200px">
                                <?= e($t['subject']) ?>
                            </span>
                        </a>
                    </td>
                    <td><small class="text-muted"><?= e($t['department_name']) ?></small></td>
                    <td><?= priority_badge($t['priority_name'], $t['priority_color']) ?></td>
                    <td><?= status_badge($t['status_name'], $t['status_color']) ?></td>
                    <?php if ($role !== 'user'): ?>
                    <td><small><?= e($t['created_by_name']) ?></small></td>
                    <?php endif; ?>
                    <?php if ($role === 'admin'): ?>
                    <td><small><?= $t['agent_name'] ? e($t['agent_name']) : '<span class="text-danger">Unassigned</span>' ?></small></td>
                    <?php endif; ?>
                    <td>
                        <?php if ($t['sla_due_date']): ?>
                        <span data-sla-due="<?= e($t['sla_due_date']) ?>"></span>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><small class="text-muted"><?= time_ago($t['created_at']) ?></small></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('ticket_view', ['id' => $t['id']]) ?>"
                               class="btn btn-outline-primary btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($role === 'admin'): ?>
                            <a href="<?= url('ticket_assign', ['id' => $t['id']]) ?>"
                               class="btn btn-outline-warning btn-sm" title="Assign">
                                <i class="bi bi-person-check"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="p-3">
            <?php render_pagination($pag, $baseUrl); ?>
        </div>
        <?php endif; ?>
    </div>
</div>
