<div class="page-header"><h1 class="page-title"><i class="bi bi-circle me-2"></i>Ticket Statuses</h1></div>
<div class="card"><div class="card-body p-0">
    <table class="table table-hover mb-0">
        <thead><tr><th>Status</th><th>Color</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($statuses as $s): ?>
        <tr>
            <td><?= status_badge($s['name'],$s['color_code']) ?></td>
            <td><span style="background:<?= e($s['color_code']) ?>;padding:3px 10px;border-radius:4px;color:#fff"><?= e($s['color_code']) ?></span></td>
            <td><span class="badge bg-<?= $s['is_active']?'success':'secondary' ?>"><?= $s['is_active']?'Yes':'No' ?></span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary"
                        onclick="editStatus(<?= $s['id'] ?>,'<?= e($s['name']) ?>','<?= e($s['color_code']) ?>',<?= $s['is_active'] ?>)">
                    <i class="bi bi-pencil"></i>
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>
<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit Status</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST">
        <?= csrf_field() ?><input type="hidden" name="id" id="editId">
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" id="editName" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Color</label><input type="color" name="color_code" id="editColor" class="form-control form-control-color"></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="is_active" id="editActive" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update</button></div>
    </form>
</div></div></div>
<script>
function editStatus(id,name,color,active){
    document.getElementById('editId').value=id; document.getElementById('editName').value=name;
    document.getElementById('editColor').value=color; document.getElementById('editActive').value=active;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
