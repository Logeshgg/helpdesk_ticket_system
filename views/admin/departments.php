<div class="page-header">
    <h1 class="page-title"><i class="bi bi-building me-2"></i>Departments</h1>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus me-1"></i>Add Department
    </button>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($departments as $d): ?>
            <tr>
                <td><strong><?= e($d['name']) ?></strong></td>
                <td><small class="text-muted"><?= e($d['description'] ?? '—') ?></small></td>
                <td><span class="badge bg-<?= $d['is_active']?'success':'secondary' ?>"><?= $d['is_active']?'Active':'Inactive' ?></span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary"
                            onclick="editDept(<?= $d['id'] ?>, '<?= e(addslashes($d['name'])) ?>', '<?= e(addslashes($d['description']??'')) ?>', <?= $d['is_active'] ?>)">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete department?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Add Department</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" action="<?= url('admin_departments') ?>">
            <?= csrf_field() ?><input type="hidden" name="action" value="create">
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Department</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" action="<?= url('admin_departments') ?>">
            <?= csrf_field() ?><input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="editId">
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label>
                    <input type="text" name="name" id="editName" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label>
                    <textarea name="description" id="editDesc" class="form-control" rows="2"></textarea></div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" id="editActive" class="form-select">
                        <option value="1">Active</option><option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div></div>
</div>
<script>
function editDept(id, name, desc, active) {
    document.getElementById('editId').value     = id;
    document.getElementById('editName').value   = name;
    document.getElementById('editDesc').value   = desc;
    document.getElementById('editActive').value = active;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
