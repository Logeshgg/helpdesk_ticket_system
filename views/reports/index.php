<div class="page-header"><h1 class="page-title"><i class="bi bi-bar-chart me-2"></i>Reports</h1></div>
<div class="row g-4">
    <?php $reports = [
        ['url'=>'report_agent','icon'=>'person-lines-fill','title'=>'Agent Report','desc'=>'Agent-wise ticket resolution performance','color'=>'primary'],
        ['url'=>'report_department','icon'=>'building','title'=>'Department Report','desc'=>'Ticket distribution by department','color'=>'success'],
        ['url'=>'report_sla','icon'=>'clock-history','title'=>'SLA Report','desc'=>'SLA compliance and breach analysis','color'=>'danger'],
        ['url'=>'report_monthly','icon'=>'calendar3','title'=>'Monthly Report','desc'=>'Monthly ticket trend and statistics','color'=>'info'],
    ];
    foreach ($reports as $r): ?>
    <div class="col-md-6 col-lg-3">
        <a href="<?= url($r['url']) ?>" class="card text-decoration-none h-100 hover-card">
            <div class="card-body text-center py-4">
                <i class="bi bi-<?= $r['icon'] ?> fs-1 text-<?= $r['color'] ?> mb-3 d-block"></i>
                <h6 class="fw-semibold"><?= $r['title'] ?></h6>
                <p class="text-muted small mb-0"><?= $r['desc'] ?></p>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
