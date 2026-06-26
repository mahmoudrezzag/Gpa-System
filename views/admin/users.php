<div class="row mb-5">
    <div class="col-md-8">
        <h1 class="display-lg">User Management</h1>
        <p class="lead">Manage students, professors, and enrollments</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="button-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">+ New User</button>
    </div>
</div>

<ul class="nav nav-tabs border-0 mb-4" id="userTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active border-0 caption-strong px-4" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button">Students</button>
    </li>
    <li class="nav-item">
        <button class="nav-link border-0 caption-strong px-4" id="professors-tab" data-bs-toggle="tab" data-bs-target="#professors" type="button">Professors</button>
    </li>
</ul>

<div class="tab-content" id="userTabsContent">
    <!-- Students Tab -->
    <div class="tab-pane fade show active" id="students" role="tabpanel">
        <div class="store-utility-card p-0 overflow-hidden">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3 caption-strong">Name</th>
                        <th class="py-3 caption-strong">Username</th>
                        <th class="px-4 py-3 caption-strong text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="px-4 body-strong"><?= h($student['name']) ?></td>
                            <td class="body"><?= h($student['username']) ?></td>
                            <td class="px-4 text-end">
                                <button class="btn btn-link text-link p-0 me-2" data-bs-toggle="modal" data-bs-target="#enrollModal<?= $student['id'] ?>">Enroll</button>
                                <form action="index.php?page=admin_users" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $student['id'] ?>">
                                    <button type="submit" class="btn btn-link text-danger p-0">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Enroll Modal -->
                        <div class="modal fade" id="enrollModal<?= $student['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content product-tile-light rounded-lg border-0 shadow-lg">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title tagline">Enroll Student</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="index.php?page=admin_users" method="POST">
                                        <input type="hidden" name="action" value="enroll">
                                        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                        <div class="modal-body py-4">
                                            <div class="mb-3">
                                                <p class="body mb-3">Student: <?= h($student['name']) ?></p>
                                                <label class="form-label caption-strong">Select Semester</label>
                                                <select name="semester_id" class="form-select search-input" required>
                                                    <?php foreach ($semesters as $semester): ?>
                                                        <option value="<?= $semester['id'] ?>" <?= $semester['is_active'] ? 'selected' : '' ?>>
                                                            <?= h($semester['name']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="button-primary">Enroll</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Professors Tab -->
    <div class="tab-pane fade" id="professors" role="tabpanel">
        <div class="store-utility-card p-0 overflow-hidden">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3 caption-strong">Name</th>
                        <th class="py-3 caption-strong">Username</th>
                        <th class="px-4 py-3 caption-strong text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($professors as $prof): ?>
                        <tr>
                            <td class="px-4 body-strong"><?= h($prof['name']) ?></td>
                            <td class="body"><?= h($prof['username']) ?></td>
                            <td class="px-4 text-end">
                                <form action="index.php?page=admin_users" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $prof['id'] ?>">
                                    <button type="submit" class="btn btn-link text-danger p-0">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content product-tile-light rounded-lg border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title tagline">New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=admin_users" method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label caption-strong">Full Name</label>
                        <input type="text" name="name" class="form-control search-input" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label caption-strong">Username</label>
                        <input type="text" name="username" class="form-control search-input" placeholder="e.g. jdoe123" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label caption-strong">Password</label>
                        <input type="password" name="password" class="form-control search-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label caption-strong">Role</label>
                        <select name="role" class="form-select search-input" required>
                            <option value="student">Student</option>
                            <option value="professor">Professor</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="button-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
