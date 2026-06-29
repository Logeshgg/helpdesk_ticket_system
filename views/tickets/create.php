<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-plus-circle me-2"></i>Create New Ticket</h1>
        <div class="page-subtitle">Raise a support request</div>
    </div>
    <a href="<?= url('tickets') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul class="mb-0 ps-3">
        <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Ticket Details</div>
            <div class="card-body">
                <form method="POST" action="<?= url('ticket_create') ?>" enctype="multipart/form-data" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Subject *</label>
                        <input type="text" name="subject" class="form-control"
                               placeholder="Brief summary of the issue"
                               value="<?= e(post('subject')) ?>"
                               maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="6"
                                  placeholder="Describe the issue in detail. Include steps to reproduce, error messages, screenshots etc."
                                  data-autoresize required><?= e(post('description')) ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Department *</label>
                            <select name="department_id" id="department_id" class="form-select" required>
                                <option value="">-- Select Department --</option>
                                <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"
                                    <?= post('department_id') == $d['id'] ? 'selected' : '' ?>>
                                    <?= e($d['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"
                                    <?= post('category_id') == $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority *</label>
                        <div class="row g-2">
                            <?php foreach ($priorities as $p): ?>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="priority_id"
                                       id="priority_<?= $p['id'] ?>" value="<?= $p['id'] ?>"
                                       <?= post('priority_id') == $p['id'] ? 'checked' : '' ?>>
                                <label class="btn btn-outline-secondary w-100"
                                       for="priority_<?= $p['id'] ?>"
                                       style="border-color:<?= e($p['color_code']) ?>;color:<?= e($p['color_code']) ?>">
                                    <i class="bi bi-flag-fill me-1"></i><?= e($p['name']) ?>
                                    <br><small style="font-size:0.7rem;opacity:0.7">SLA: <?= $p['sla_hours'] ?>h</small>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Attachment <small class="text-muted">(optional, max 10MB)</small></label>
                        <input type="file" name="attachment" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt,.log,.zip">
                        <div class="form-text">Allowed: jpg, png, pdf, doc, docx, txt, log, zip</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>Submit Ticket
                        </button>
                        <a href="<?= url('tickets') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>SLA Guidelines</div>
            <div class="card-body p-3">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><span class="badge" style="background:#dc3545">Critical</span>
                        <span class="ms-2 small">4 hours response</span></li>
                    <li class="mb-2"><span class="badge" style="background:#fd7e14">High</span>
                        <span class="ms-2 small">8 hours response</span></li>
                    <li class="mb-2"><span class="badge" style="background:#ffc107;color:#000">Medium</span>
                        <span class="ms-2 small">24 hours response</span></li>
                    <li><span class="badge" style="background:#198754">Low</span>
                        <span class="ms-2 small">48 hours response</span></li>
                </ul>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-lightbulb me-2"></i>Tips</div>
            <div class="card-body p-3 small text-muted">
                <ul class="ps-3 mb-0">
                    <li>Be specific about the issue</li>
                    <li>Include error messages exactly</li>
                    <li>Mention steps to reproduce</li>
                    <li>Attach screenshots when possible</li>
                    <li>Select correct department for faster resolution</li>
                </ul>
            </div>
        </div>
    </div>
</div>
