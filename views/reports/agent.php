<div class="page-header">
    <div><h1 class="page-title"><i class="bi bi-person-lines-fill me-2"></i>Agent Performance Report</h1></div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i></button>
        <a href="<?= url('reports') ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>
<form method="GET" action="<?= url('report_agent') ?>" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">From</label><input type="date" name="from" class="form-control form-control-sm" value="<?= e($fromDate) ?>"></div>
        <div class="col-md-3"><label class="form-label small">To</label><input type="date" name="to" class="form-control form-control-sm" value="<?= e($toDate) ?>"></div>
        <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Apply</button></div>
    </div>
</form>
<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Agent</th><th>Total</th><th>Resolved</th><th>Closed</th><th>SLA Breached</th><th>Avg Resolve Time</th><th>Resolution Rate</th></tr></thead>
            <tbody>
            <?php foreach ($data as $row):
                $rate = $row['total']>0 ? round(($row['resolved']+$row['closed'])/$row['total']*100):0;
            ?>
            <tr>
                <td><strong><?= e($row['agent']) ?></strong><br><small class="text-muted"><?= e($row['email']) ?></small></td>
                <td><?= $row['total'] ?></td>
                <td class="text-success fw-semibold"><?= $row['resolved'] ?></td>
                <td><?= $row['closed'] ?></td>
                <td><?= $row['sla_breached']>0 ? '<span class="text-danger">'.$row['sla_breached'].'</span>' : '0' ?></td>
                <td><?= $row['avg_hrs'] ? round($row['avg_hrs'],1).'h avg' : '—' ?></td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height:8px;min-width:80px">
                            <div class="progress-bar bg-<?= $rate>=70?'success':($rate>=40?'warning':'danger') ?>" style="width:<?= $rate ?>%"></div>
                        </div>
                        <strong><?= $rate ?>%</strong>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div></div>
