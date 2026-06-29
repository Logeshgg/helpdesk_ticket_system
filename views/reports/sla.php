<div class="page-header">
    <div><h1 class="page-title"><i class="bi bi-clock-history me-2"></i>SLA Report</h1></div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i></button>
        <a href="<?= url('reports') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<form method="GET" action="<?= url('report_sla') ?>" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">From</label>
            <input type="date" name="from" class="form-control form-control-sm" value="<?= e($fromDate) ?>"></div>
        <div class="col-md-3"><label class="form-label small">To</label>
            <input type="date" name="to" class="form-control form-control-sm" value="<?= e($toDate) ?>"></div>
        <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Apply</button></div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card stat-primary"><div class="stat-value"><?= $total ?></div><div class="stat-label">Total Tickets</div><i class="bi bi-ticket-detailed stat-icon"></i></div></div>
    <div class="col-md-4"><div class="stat-card stat-danger"><div class="stat-value"><?= $breached ?></div><div class="stat-label">SLA Breached</div><i class="bi bi-exclamation-triangle stat-icon"></i></div></div>
    <div class="col-md-4"><div class="stat-card stat-success"><div class="stat-value"><?= $total > 0 ? round(($total-$breached)/$total*100).'%' : '—' ?></div><div class="stat-label">SLA Compliance</div><i class="bi bi-check-circle stat-icon"></i></div></div>
</div>

<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Ticket #</th><th>Subject</th><th>Priority</th><th>SLA Hours</th><th>SLA Due</th><th>Status</th><th>Agent</th><th>SLA</th></tr></thead>
            <tbody>
            <?php foreach ($data as $row): ?>
            <tr class="<?= $row['sla_breached']?'sla-breached':'' ?>">
                <td><strong><?= e($row['ticket_number']) ?></strong></td>
                <td class="text-truncate" style="max-width:180px"><?= e($row['subject']) ?></td>
                <td><small><?= e($row['priority']) ?></small></td>
                <td><?= $row['sla_hours'] ?>h</td>
                <td><small><?= fmt_date($row['sla_due_date']) ?></small></td>
                <td><span class="badge bg-secondary"><?= e($row['status']) ?></span></td>
                <td><small><?= e($row['agent']??'Unassigned') ?></small></td>
                <td>
                    <?php if ($row['sla_breached']): ?>
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Breached</span>
                    <?php else: ?>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>OK</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div></div>
