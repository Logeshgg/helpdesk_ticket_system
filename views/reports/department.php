<div class="page-header">
    <div><h1 class="page-title"><i class="bi bi-building me-2"></i>Department Report</h1></div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i></button>
        <a href="<?= url('reports') ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>
<form method="GET" action="<?= url('report_department') ?>" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">From</label><input type="date" name="from" class="form-control form-control-sm" value="<?= e($fromDate) ?>"></div>
        <div class="col-md-3"><label class="form-label small">To</label><input type="date" name="to" class="form-control form-control-sm" value="<?= e($toDate) ?>"></div>
        <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Apply</button></div>
    </div>
</form>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card"><div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead><tr><th>Department</th><th>Total</th><th>Resolved</th><th>SLA Breached</th><th>Resolution %</th></tr></thead>
                <tbody>
                <?php foreach ($data as $row):
                    $rate = $row['total']>0 ? round($row['resolved']/$row['total']*100):0; ?>
                <tr>
                    <td><strong><?= e($row['department']) ?></strong></td>
                    <td><?= $row['total'] ?></td>
                    <td class="text-success"><?= $row['resolved'] ?></td>
                    <td><?= $row['breached']>0?'<span class="text-danger">'.$row['breached'].'</span>':'0' ?></td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="progress flex-grow-1" style="height:6px">
                                <div class="progress-bar" style="width:<?= $rate ?>%"></div>
                            </div><?= $rate ?>%
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-header">Distribution</div>
        <div class="card-body"><canvas id="deptChart" height="250"></canvas></div></div>
    </div>
</div>
<?php
$labels = array_column($data,'department');
$vals   = array_column($data,'total');
?>
<script>
document.addEventListener('DOMContentLoaded',function(){
    renderDoughnut('deptChart',<?= json_encode($labels) ?>,<?= json_encode($vals) ?>,
        ['#0d6efd','#198754','#ffc107','#dc3545','#0dcaf0','#6f42c1','#fd7e14','#20c997']);
});
</script>
