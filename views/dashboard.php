<?php $role = current_role(); ?>

<!-- ── Page Header ──────────────────────────────────────────── -->
<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h1>
        <div class="page-subtitle">Welcome back, <?= e($_SESSION['user_name']) ?> · <?= date('l, d M Y') ?></div>
    </div>
    <?php if ($role === 'user'): ?>
    <a href="<?= url('ticket_create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>New Ticket
    </a>
    <?php endif; ?>
</div>

<!-- ── Stat Cards ────────────────────────────────────────────── -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-primary h-100">
            <div class="stat-value"><?= $counts['total'] ?></div>
            <div class="stat-label">Total Tickets</div>
            <i class="bi bi-ticket-detailed stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-info h-100">
            <div class="stat-value"><?= $counts['open'] ?></div>
            <div class="stat-label">Open</div>
            <i class="bi bi-inbox stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-warning h-100">
            <div class="stat-value"><?= $counts['assigned'] ?? 0 ?></div>
            <div class="stat-label"><?= $role === 'agent' ? 'Assigned' : 'In Progress' ?></div>
            <i class="bi bi-person-check stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-success h-100">
            <div class="stat-value"><?= $counts['resolved'] ?></div>
            <div class="stat-label">Resolved</div>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-danger h-100">
            <div class="stat-value"><?= $counts['critical'] ?></div>
            <div class="stat-label">Critical</div>
            <i class="bi bi-exclamation-triangle stat-icon"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card stat-purple h-100">
            <div class="stat-value"><?= $counts['breached'] ?></div>
            <div class="stat-label">SLA Breached</div>
            <i class="bi bi-clock-history stat-icon"></i>
        </div>
    </div>
</div>

<!-- ── Additional Stats Row ──────────────────────────────────── -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="h4 fw-bold text-primary mb-0"><?= $counts['today'] ?></div>
            <div class="small text-muted mt-1">Today's Tickets</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="h4 fw-bold text-info mb-0"><?= $counts['monthly'] ?></div>
            <div class="small text-muted mt-1">This Month</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="h4 fw-bold text-warning mb-0"><?= $counts['pending'] ?></div>
            <div class="small text-muted mt-1">Pending User</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3">
            <div class="h4 fw-bold text-secondary mb-0"><?= $counts['closed'] ?></div>
            <div class="small text-muted mt-1">Closed</div>
        </div>
    </div>
</div>

<?php if ($role === 'admin' && !empty($statusChart)): ?>
<!-- ── Charts (Admin only) ────────────────────────────────────── -->
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart me-2"></i>Tickets by Status</span>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i>Tickets by Department
            </div>
            <div class="card-body">
                <canvas id="deptChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Trend Chart -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-graph-up me-2"></i>7-Day Ticket Trend
    </div>
    <div class="card-body">
        <canvas id="trendChart" height="80"></canvas>
    </div>
</div>

<?php
// Build JSON for charts
$statusLabels = array_column($statusChart, 'name');
$statusData   = array_column($statusChart, 'cnt');
$statusColors = array_column($statusChart, 'color_code');

$deptLabels   = array_column($deptChart, 'name');
$deptData     = array_column($deptChart, 'cnt');

// Build trend (fill in missing days)
$trendMap = [];
foreach ($trendData as $t) $trendMap[$t['day']] = (int)$t['cnt'];
$trendLabels = $trendValues = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $trendLabels[] = date('d M', strtotime($d));
    $trendValues[] = $trendMap[$d] ?? 0;
}
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    renderDoughnut('statusChart',
        <?= json_encode($statusLabels) ?>,
        <?= json_encode($statusData) ?>,
        <?= json_encode($statusColors) ?>
    );
    renderBar('deptChart',
        <?= json_encode($deptLabels) ?>,
        [{ label: 'Active Tickets', data: <?= json_encode($deptData) ?>,
           backgroundColor: '#2563a8', borderRadius: 4 }]
    );
    renderLine('trendChart',
        <?= json_encode($trendLabels) ?>,
        [{ label: 'Tickets', data: <?= json_encode($trendValues) ?>,
           borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,0.1)', fill: true }]
    );
});
</script>

<!-- Agent Performance Table (Admin) -->
<?php if (!empty($agentPerf)): ?>
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-people me-2"></i>Agent Performance Summary
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Agent</th>
                        <th>Assigned</th>
                        <th>Resolved</th>
                        <th>SLA Breached</th>
                        <th>Resolution Rate</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($agentPerf as $a):
                    $rate = $a['total'] > 0 ? round($a['resolved'] / $a['total'] * 100) : 0;
                ?>
                <tr>
                    <td><strong><?= e($a['first_name'] . ' ' . $a['last_name']) ?></strong></td>
                    <td><?= $a['total'] ?></td>
                    <td><span class="text-success fw-semibold"><?= $a['resolved'] ?></span></td>
                    <td><?= $a['breached'] > 0 ? '<span class="text-danger">'.$a['breached'].'</span>' : '0' ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px">
                                <div class="progress-bar bg-<?= $rate >= 70 ? 'success' : ($rate >= 40 ? 'warning' : 'danger') ?>"
                                     style="width:<?= $rate ?>%"></div>
                            </div>
                            <small><?= $rate ?>%</small>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- ── Recent Tickets ─────────────────────────────────────────── -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Recent Tickets</span>
        <a href="<?= url('tickets') ?>" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentTickets)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>No tickets yet.
            <?php if ($role === 'user'): ?>
            <a href="<?= url('ticket_create') ?>" class="btn btn-sm btn-primary mt-2">Create First Ticket</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Subject</th>
                        <th>Department</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentTickets as $t): ?>
                <tr class="priority-<?= strtolower(e($t['priority_name'])) ?> <?= $t['sla_breached'] ? 'sla-breached' : '' ?>">
                    <td>
                        <a href="<?= url('ticket_view', ['id' => $t['id']]) ?>"
                           class="fw-semibold text-primary text-decoration-none">
                            <?= e($t['ticket_number']) ?>
                        </a>
                    </td>
                    <td class="text-truncate" style="max-width:200px"><?= e($t['subject']) ?></td>
                    <td><small><?= e($t['department_name']) ?></small></td>
                    <td><?= priority_badge($t['priority_name'], $t['priority_color']) ?></td>
                    <td><?= status_badge($t['status_name'], $t['status_color']) ?></td>
                    <td><small class="text-muted"><?= time_ago($t['created_at']) ?></small></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
