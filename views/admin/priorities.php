<div class="page-header">
    <h1 class="page-title"><i class="bi bi-flag me-2"></i>Priorities & SLA</h1>
</div>
<div class="card"><div class="card-body p-0">
    <table class="table table-hover mb-0">
        <thead><tr><th>Priority</th><th>SLA Hours</th><th>Color</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($priorities as $p): ?>
        <tr>
            <td><?= priority_badge($p['name'], $p['color_code']) ?></td>
            <td><strong><?= $p['sla_hours'] ?>h</strong></td>
            <td><span style="background:<?= e($p['color_code']) ?>;padding:3px 10px;border-radius:4px;color:#fff"><?= e($p['color_code']) ?></span></td>
            <td><span class="badge bg-<?= $p['is_active']?'success':'secondary' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary"
                        onclick="editPriority(<?= $p['id'] ?>,'<?= e($p['name']) ?>',<?= $p['sla_hours'] ?>,'<?= e($p['color_code']) ?>',<?= $p['is_active'] ?>)">
                    <i class="bi bi-pencil"></i> Edit
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit Priority</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST">
        <?= csrf_field() ?><input type="hidden" name="id" id="editId">
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" id="editName" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">SLA Hours</label><input type="number" name="sla_hours" id="editHours" class="form-control" min="1" required></div>
            <div class="mb-3"><label class="form-label">Color Code</label><input type="color" name="color_code" id="editColor" class="form-control form-control-color"></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="is_active" id="editActive" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update</button></div>
    </form>
</div></div></div>
<script>
function editPriority(id,name,hours,color,active){
    document.getElementById('editId').value=id; document.getElementById('editName').value=name;
    document.getElementById('editHours').value=hours; document.getElementById('editColor').value=color;
    document.getElementById('editActive').value=active;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
