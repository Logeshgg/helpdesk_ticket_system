<div class="page-header"><h1 class="page-title"><i class="bi bi-journal-text me-2"></i>Audit Logs</h1></div>
<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Table</th><th>Record ID</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><small><?= fmt_date($log['created_at']) ?></small></td>
                <td><small><?= e($log['user_name']??'System') ?></small></td>
                <td><code style="font-size:0.75rem"><?= e($log['action']) ?></code></td>
                <td><small><?= e($log['table_name']??'—') ?></small></td>
                <td><small><?= $log['record_id']??'—' ?></small></td>
                <td><small class="text-muted"><?= e($log['ip_address']??'—') ?></small></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3"><?php render_pagination($pag, url('admin_audit_logs')); ?></div>
</div></div>
