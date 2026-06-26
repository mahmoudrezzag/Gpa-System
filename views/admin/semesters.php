<?php
$pageTitle = 'Semesters';
$activeNav = 'admin.semesters';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar3 me-2"></i>Manage Semesters</h4>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#semModal">
        <i class="bi bi-plus-lg me-1"></i>New Semester
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Label</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($semesters as $s): ?>
            <tr>
                <td class="text-muted small"><?= $s['id'] ?></td>
                <td class="fw-semibold"><?= e($s['label']) ?></td>
                <td><?= e($s['academic_year']) ?></td>
                <td>
                    <?php if ($s['is_active']): ?>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Inactive</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <div class="btn-group btn-group-sm">
                        <?php if (!$s['is_active']): ?>
                        <form method="POST" action="index.php?page=admin.toggleSem" class="d-inline">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button class="btn btn-outline-success btn-sm" title="Set Active">
                                <i class="bi bi-toggle-on"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                        <button class="btn btn-outline-primary btn-sm"
                                onclick="editSem(<?= $s['id'] ?>, '<?= e($s['label']) ?>', '<?= e($s['academic_year']) ?>')"
                                title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="index.php?page=admin.deleteSem" class="d-inline"
                              onsubmit="return confirm('Delete this semester?')">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($semesters)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No semesters yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="semModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="index.php?page=admin.saveSem" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="semModalTitle">New Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="semId">
                <div class="mb-3">
                    <label class="form-label">Label <span class="text-muted small">(e.g. S1, S2)</span></label>
                    <input type="text" name="label" id="semLabel" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Academic Year <span class="text-muted small">(e.g. 2024/2025)</span></label>
                    <input type="text" name="academic_year" id="semYear" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSem(id, label, year) {
    document.getElementById('semModalTitle').textContent = 'Edit Semester';
    document.getElementById('semId').value    = id;
    document.getElementById('semLabel').value = label;
    document.getElementById('semYear').value  = year;
    new bootstrap.Modal(document.getElementById('semModal')).show();
}
document.getElementById('semModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('semModalTitle').textContent = 'New Semester';
    document.getElementById('semId').value = '';
    document.getElementById('semLabel').value = '';
    document.getElementById('semYear').value  = '';
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>