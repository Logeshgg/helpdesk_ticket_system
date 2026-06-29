<div class="page-header">
    <div><h1 class="page-title"><i class="bi bi-calendar3 me-2"></i>Monthly Report — <?= $year ?></h1></div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i></button>
        <a href="<?= url('reports') ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>
<form method="GET" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Year</label>
            <select name="year" class="form-select form-select-sm">
                <?php for ($y=date('Y'); $y>=2020; $y--): ?>
                <option value="<?= $y ?>" <?= $y==$year?'selected':'' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select></div>
        <input type="hidden" name="page" value="report_monthly">
        <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Apply</button></div>
    </div>
</form>

<div class="card mb-4"><div class="card-header">Monthly Trend</div>
<div class="card-body"><canvas id="monthlyChart" height="80"></canvas></div></div>

<div class="card"><div class="card-body p-0">
    <table class="table table-hover mb-0">
        <thead><tr><th>Month</th><th>Total</th><th>Resolved</th><th>SLA Breached</th><th>Resolution Rate</th></tr></thead>
        <tbody>
        <?php foreach ($data as $row):
            $rate = $row['total']>0?round($row['resolved']/$row['total']*100):0; ?>
        <tr>
            <td><strong><?= e($row['month_name']) ?></strong></td>
            <td><?= $row['total'] ?></td>
            <td class="text-success"><?= $row['resolved'] ?></td>
            <td><?= $row['breached']>0?'<span class="text-danger">'.$row['breached'].'</span>':'0' ?></td>
            <td>
                <div class="d-flex gap-2 align-items-center">
                    <div class="progress flex-grow-1" style="height:6px">
                        <div class="progress-bar bg-success" style="width:<?= $rate ?>%"></div>
                    </div><?= $rate ?>%
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>

<?php
// Pad all 12 months
$monthMap = [];
foreach ($data as $r) $monthMap[(int)$r['m']] = $r;
$labels=$totals=$resolved=[];
for ($m=1;$m<=12;$m++){
    $labels[]   = date('M',mktime(0,0,0,$m,1));
    $totals[]   = $monthMap[$m]['total'] ?? 0;
    $resolved[] = $monthMap[$m]['resolved'] ?? 0;
}
?>
<script>
document.addEventListener('DOMContentLoaded',function(){
    renderBar('monthlyChart',<?= json_encode($labels) ?>,[
        {label:'Total',data:<?= json_encode($totals) ?>,backgroundColor:'rgba(37,99,168,0.7)',borderRadius:4},
        {label:'Resolved',data:<?= json_encode($resolved) ?>,backgroundColor:'rgba(25,135,84,0.7)',borderRadius:4}
    ]);
});
</script>
