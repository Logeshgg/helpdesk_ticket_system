<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-person-check me-2"></i>Assign Ticket</h1>
        <div class="page-subtitle"><?= e($ticket['ticket_number']) ?> — <?= e($ticket['subject']) ?></div>
    </div>
    <a href="<?= url('ticket_view',['id'=>$ticket['id']]) ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Ticket
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Select Agent</div>
            <div class="card-body">
                <form method="POST" action="<?= url('ticket_assign',['id'=>$ticket['id']]) ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Current Agent</label>
                        <div class="form-control-plaintext fw-semibold">
                            <?= $ticket['agent_name'] ? e($ticket['agent_name']) : '<span class="text-danger">Unassigned</span>' ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Assign To *</label>
                        <select name="agent_id" class="form-select" required>
                            <option value="">-- Select Agent --</option>
                            <?php foreach ($agents as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= $ticket['assigned_to'] == $a['id'] ? 'selected':'' ?>>
                                <?= e($a['first_name'] . ' ' . $a['last_name']) ?> (<?= e($a['email']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-check me-2"></i>Assign Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Ticket Summary</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tr><th class="ps-3">Ticket #</th><td><?= e($ticket['ticket_number']) ?></td></tr>
                    <tr><th class="ps-3">Department</th><td><?= e($ticket['department_name']) ?></td></tr>
                    <tr><th class="ps-3">Priority</th><td><?= priority_badge($ticket['priority_name'],$ticket['priority_color']) ?></td></tr>
                    <tr><th class="ps-3">Status</th><td><?= status_badge($ticket['status_name'],$ticket['status_color']) ?></td></tr>
                    <tr><th class="ps-3">SLA Due</th>
                        <td><?= $ticket['sla_due_date'] ? fmt_date($ticket['sla_due_date']) : '—' ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
