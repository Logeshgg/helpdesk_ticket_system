<div class="page-header"><h1 class="page-title"><i class="bi bi-shield-lock me-2"></i>Login Logs</h1></div>
<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Time</th><th>Email</th><th>Status</th><th>IP Address</th><th>Browser</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><small><?= fmt_date($log['created_at']) ?></small></td>
                <td><?= e($log['email']) ?></td>
                <td><span class="badge bg-<?= $log['status']==='success'?'success':'danger' ?>"><?= ucfirst($log['status']) ?></span></td>
                <td><small><?= e($log['ip_address']??'—') ?></small></td>
                <td><small class="text-muted text-truncate d-inline-block" style="max-width:200px"><?= e(substr($log['user_agent']??'',0,80)) ?></small></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3"><?php render_pagination($pag, url('admin_login_logs')); ?></div>
</div></div>
