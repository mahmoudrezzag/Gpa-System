<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="display-lg">Professor Dashboard</h1>
        <p class="lead">Grade entries and course management</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="store-utility-card">
            <h3 class="body-strong mb-3">Select Semester & Course</h3>
            <div class="mb-3">
                <label class="form-label caption-strong">Semester</label>
                <select id="semesterSelect" class="form-select search-input">
                    <?php foreach ($semesters as $semester): ?>
                        <option value="<?= $semester['id'] ?>" <?= $semester['is_active'] ? 'selected' : '' ?>><?= h($semester['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label caption-strong">Course</label>
                <select id="courseSelect" class="form-select search-input">
                    <option value="">Select Semester First</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div id="gradeTableContainer" class="store-utility-card p-0 overflow-hidden d-none">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h3 id="courseTitle" class="body-strong mb-0">Course Name</h3>
                <button id="saveGradesBtn" class="button-primary">Save All Grades</button>
            </div>
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3 caption-strong">Student Name</th>
                        <th class="py-3 caption-strong text-center">Grade (0.0 - 4.0)</th>
                    </tr>
                </thead>
                <tbody id="studentGradeList">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
        
        <div id="noCourseSelected" class="product-tile-parchment text-center py-5 rounded-lg">
            <p class="lead text-muted">Select a semester and course to view students and enter grades.</p>
        </div>
    </div>
</div>

<script src="public/js/professor.js"></script>
