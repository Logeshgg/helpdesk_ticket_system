<?php $role = current_role(); $userId = current_user_id(); ?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <?= e($ticket['ticket_number']) ?>
            <?= status_badge($ticket['status_name'], $ticket['status_color']) ?>
            <?= priority_badge($ticket['priority_name'], $ticket['priority_color']) ?>
        </h1>
        <div class="page-subtitle"><?= e($ticket['subject']) ?></div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= url('tickets') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <?php if ($role === 'admin'): ?>
        <a href="<?= url('ticket_assign', ['id' => $ticket['id']]) ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-person-check me-1"></i>Assign
        </a>
        <?php endif; ?>
        <?php if (in_array($ticket['status_id'], [1,2,3,4]) && ($role === 'admin' || ($role === 'user' && $ticket['created_by'] == $userId))): ?>
        <a href="<?= url('ticket_close', ['id' => $ticket['id']]) ?>"
           class="btn btn-danger btn-sm"
           data-confirm="Close this ticket?">
            <i class="bi bi-x-circle me-1"></i>Close
        </a>
        <?php endif; ?>
        <?php if ($ticket['status_id'] == 6 && $role === 'user' && $ticket['created_by'] == $userId): ?>
        <a href="<?= url('ticket_reopen', ['id' => $ticket['id']]) ?>"
           class="btn btn-success btn-sm"
           data-confirm="Reopen this ticket?">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reopen
        </a>
        <?php endif; ?>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer"></i>
        </button>
    </div>
</div>

<div class="row g-4">

    <!-- LEFT: Thread -->
    <div class="col-lg-8">

        <!-- Original Ticket -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <strong><?= e($ticket['created_by_name']) ?></strong>
                    <span class="badge bg-secondary ms-2">Reporter</span>
                </div>
                <small class="text-muted"><?= fmt_date($ticket['created_at']) ?></small>
            </div>
            <div class="card-body">
                <p class="mb-0" style="white-space:pre-wrap"><?= e($ticket['description']) ?></p>
            </div>
        </div>

        <!-- Replies -->
        <?php foreach ($replies as $reply):
            $isInternal = (bool)$reply['is_internal'];
            $byRole     = $reply['role'];
            $classes    = $isInternal ? 'reply-card internal' : "reply-card by-{$byRole}";
        ?>
        <?php if ($isInternal && $role === 'user') continue; // Users can't see internal notes ?>
        <div class="<?= $classes ?> mb-3">
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <strong><?= e($reply['user_name']) ?></strong>
                    <span class="badge bg-secondary ms-1 text-capitalize"><?= e($byRole) ?></span>
                    <?php if ($isInternal): ?>
                    <span class="badge bg-warning text-dark ms-1">Internal Note</span>
                    <?php endif; ?>
                </div>
                <small class="text-muted"><?= fmt_date($reply['created_at']) ?></small>
            </div>
            <p class="mb-0 small" style="white-space:pre-wrap"><?= e($reply['message']) ?></p>
        </div>
        <?php endforeach; ?>

        <!-- Reply Form -->
        <?php if ($ticket['status_id'] != 6 && $ticket['status_id'] != 7): ?>
        <div class="card">
            <div class="card-header"><i class="bi bi-reply me-2"></i>Add Reply</div>
            <div class="card-body">
                <form method="POST" action="<?= url('ticket_reply') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">

                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="4"
                                  placeholder="Type your reply here..." required
                                  data-autoresize></textarea>
                    </div>

                    <?php if ($role !== 'user'): ?>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox"
                               name="is_internal" id="internalNote" value="1">
                        <label class="form-check-label" for="internalNote">
                            <i class="bi bi-eye-slash me-1"></i>Internal Note
                            <small class="text-muted">(only agents & admin can see)</small>
                        </label>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small">Attachment (optional)</label>
                        <input type="file" name="attachment" class="form-control form-control-sm">
                    </div>

                    <?php if ($role !== 'user'): ?>
                    <div class="mb-3">
                        <label class="form-label small">Change Status</label>
                        <select name="status_id" class="form-select form-select-sm" style="max-width:200px">
                            <option value="">Keep Current</option>
                            <?php foreach ($statuses as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $s['id'] == $ticket['status_id'] ? 'selected' : '' ?>>
                                <?= e($s['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-send me-1"></i>Send Reply
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- RIGHT: Info Panel -->
    <div class="col-lg-4">

        <!-- Ticket Info -->
        <div class="card mb-3">
            <div class="card-header">Ticket Information</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tr><th class="ps-3" width="40%">Ticket #</th>
                        <td class="fw-semibold"><?= e($ticket['ticket_number']) ?></td></tr>
                    <tr><th class="ps-3">Department</th>
                        <td><?= e($ticket['department_name']) ?></td></tr>
                    <tr><th class="ps-3">Category</th>
                        <td><?= e($ticket['category_name']) ?></td></tr>
                    <tr><th class="ps-3">Priority</th>
                        <td><?= priority_badge($ticket['priority_name'], $ticket['priority_color']) ?></td></tr>
                    <tr><th class="ps-3">Status</th>
                        <td><?= status_badge($ticket['status_name'], $ticket['status_color']) ?></td></tr>
                    <tr><th class="ps-3">Reporter</th>
                        <td><?= e($ticket['created_by_name']) ?></td></tr>
                    <tr><th class="ps-3">Agent</th>
                        <td><?= $ticket['agent_name'] ? e($ticket['agent_name']) : '<span class="text-danger small">Unassigned</span>' ?></td></tr>
                    <tr><th class="ps-3">SLA Due</th>
                        <td>
                            <?php if ($ticket['sla_due_date']): ?>
                                <?php if ($ticket['sla_breached']): ?>
                                <span class="badge bg-danger">SLA Breached</span>
                                <?php else: ?>
                                <span data-sla-due="<?= e($ticket['sla_due_date']) ?>"></span>
                                <?php endif; ?>
                            <?php else: ?>—<?php endif; ?>
                        </td></tr>
                    <tr><th class="ps-3">Created</th>
                        <td><small><?= fmt_date($ticket['created_at']) ?></small></td></tr>
                    <?php if ($ticket['resolved_at']): ?>
                    <tr><th class="ps-3">Resolved</th>
                        <td><small><?= fmt_date($ticket['resolved_at']) ?></small></td></tr>
                    <?php endif; ?>
                    <?php if ($ticket['closed_at']): ?>
                    <tr><th class="ps-3">Closed</th>
                        <td><small><?= fmt_date($ticket['closed_at']) ?></small></td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Attachments -->
        <?php if (!empty($attachments)): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-paperclip me-2"></i>Attachments (<?= count($attachments) ?>)</div>
            <div class="card-body p-2">
                <?php foreach ($attachments as $att): ?>
                <div class="d-flex align-items-center gap-2 p-2 border-bottom">
                    <i class="bi bi-file-earmark text-primary"></i>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="small fw-semibold text-truncate"><?= e($att['original_name']) ?></div>
                        <div class="text-muted" style="font-size:0.7rem">
                            <?= fmt_filesize($att['file_size']) ?> · <?= time_ago($att['created_at']) ?>
                        </div>
                    </div>
                    <a href="<?= UPLOADS_URL ?>/<?= e($att['stored_name']) ?>"
                       target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-1">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Timeline -->
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Activity Timeline</div>
            <div class="card-body">
                <div class="timeline">
                    <?php foreach ($timeline as $log): ?>
                    <div class="timeline-item">
                        <div class="timeline-icon"><i class="bi bi-dot fs-4"></i></div>
                        <div class="timeline-content">
                            <div><?= e($log['description']) ?></div>
                            <div class="time"><?= e($log['user_name']) ?> · <?= time_ago($log['created_at']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
