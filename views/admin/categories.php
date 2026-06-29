<div class="page-header">
    <h1 class="page-title"><i class="bi bi-tags me-2"></i>Categories</h1>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus me-1"></i>Add Category
    </button>
</div>
<div class="card"><div class="card-body p-0">
    <table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Department</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= e($c['name']) ?></td>
            <td><small><?= $c['department_name'] ? e($c['department_name']) : '—' ?></small></td>
            <td><span class="badge bg-<?= $c['is_active']?'success':'secondary' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary"
                        onclick="editCat(<?= $c['id'] ?>,'<?= e(addslashes($c['name'])) ?>',<?= $c['department_id']??0 ?>,'<?= e(addslashes($c['description']??'')) ?>',<?= $c['is_active'] ?>)">
                    <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                    <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST">
        <?= csrf_field() ?><input type="hidden" name="action" value="create">
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Department</label>
                <select name="department_id" class="form-select"><option value="">All Departments</option>
                    <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?>
                </select></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
</div></div></div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST">
        <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" id="editId">
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" id="editName" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Department</label>
                <select name="department_id" id="editDept" class="form-select"><option value="">All</option>
                    <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?>
                </select></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="is_active" id="editActive" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update</button></div>
    </form>
</div></div></div>
<script>
function editCat(id,name,deptId,desc,active){
    document.getElementById('editId').value=id; document.getElementById('editName').value=name;
    document.getElementById('editDept').value=deptId; document.getElementById('editActive').value=active;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
