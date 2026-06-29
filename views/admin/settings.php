<div class="page-header"><h1 class="page-title"><i class="bi bi-gear me-2"></i>System Settings</h1></div>
<div class="row g-4">
    <div class="col-lg-8">
        <form method="POST" action="<?= url('admin_settings') ?>">
            <?= csrf_field() ?>
            <div class="card mb-3">
                <div class="card-header">General Settings</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name']??'') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="<?= e($settings['company_name']??'') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Site Email</label>
                            <input type="email" name="site_email" class="form-control" value="<?= e($settings['site_email']??'') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tickets Per Page</label>
                            <input type="number" name="tickets_per_page" class="form-control" min="5" max="100" value="<?= e($settings['tickets_per_page']??15) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Auto-close (days)</label>
                            <input type="number" name="auto_close_days" class="form-control" min="1" value="<?= e($settings['auto_close_days']??7) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <select name="timezone" class="form-select">
                                <?php foreach (DateTimeZone::listIdentifiers() as $tz): ?>
                                <option value="<?= e($tz) ?>" <?= ($settings['timezone']??'') === $tz ? 'selected':'' ?>><?= e($tz) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Email (SMTP) Settings <span class="badge bg-warning text-dark ms-2">Demo</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control" value="<?= e($settings['smtp_host']??'') ?>"></div>
                        <div class="col-md-4"><label class="form-label">SMTP Port</label>
                            <input type="number" name="smtp_port" class="form-control" value="<?= e($settings['smtp_port']??587) ?>"></div>
                        <div class="col-md-6"><label class="form-label">SMTP User</label>
                            <input type="text" name="smtp_user" class="form-control" value="<?= e($settings['smtp_user']??'') ?>"></div>
                        <div class="col-md-6"><label class="form-label">SMTP Password</label>
                            <input type="password" name="smtp_pass" class="form-control" placeholder="Leave blank to keep current"></div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Settings</button>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">System Info</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tr><th class="ps-3">PHP Version</th><td><?= PHP_VERSION ?></td></tr>
                    <tr><th class="ps-3">App Version</th><td><?= APP_VERSION ?></td></tr>
                    <tr><th class="ps-3">Environment</th><td><span class="badge bg-<?= APP_ENV==='production'?'danger':'warning' ?>"><?= APP_ENV ?></span></td></tr>
                    <tr><th class="ps-3">Server Time</th><td><?= date('d M Y H:i:s') ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
