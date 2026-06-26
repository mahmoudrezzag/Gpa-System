<?php
$pageTitle = 'Courses';
$activeNav = 'admin.courses';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2"></i>Manage Courses</h4>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#courseModal">
        <i class="bi bi-plus-lg me-1"></i>New Course
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Course Name</th>
                    <th>Semester</th>
                    <th>Credits</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($courses as $c): ?>
            <tr>
                <td class="text-muted small"><?= $c['id'] ?></td>
                <td class="fw-semibold"><?= e($c['name']) ?></td>
                <td><span class="badge bg-secondary"><?= e($c['sem_label']) ?> <?= e($c['academic_year']) ?></span></td>
                <td><?= $c['credits'] ?> cr</td>
                <td class="text-end">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary btn-sm"
                                onclick="editCourse(<?= $c['id'] ?>, '<?= e(addslashes($c['name'])) ?>', <?= $c['credits'] ?>, <?= $c['semester_id'] ?>)">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="index.php?page=admin.deleteCourse" class="d-inline"
                              onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($courses)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No courses yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="courseModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="index.php?page=admin.saveCourse" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="courseModalTitle">New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="courseId">
                <div class="mb-3">
                    <label class="form-label">Course Name</label>
                    <input type="text" name="name" id="courseName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Credits</label>
                    <input type="number" name="credits" id="courseCredits" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select name="semester_id" id="courseSem" class="form-select" required>
                        <option value="">-- Select Semester --</option>
                        <?php foreach ($semesters as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= e($s['label']) ?> — <?= e($s['academic_year']) ?></option>
                        <?php endforeach; ?>
                    </select>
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
function editCourse(id, name, credits, semId) {
    document.getElementById('courseModalTitle').textContent = 'Edit Course';
    document.getElementById('courseId').value      = id;
    document.getElementById('courseName').value    = name;
    document.getElementById('courseCredits').value = credits;
    document.getElementById('courseSem').value     = semId;
    new bootstrap.Modal(document.getElementById('courseModal')).show();
}
document.getElementById('courseModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('courseModalTitle').textContent = 'New Course';
    ['courseId','courseName','courseCredits'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('courseSem').value = '';
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>