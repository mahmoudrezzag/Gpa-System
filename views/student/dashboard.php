<div class="row mb-5">
    <div class="col-md-8">
        <h1 class="display-lg">Student Dashboard</h1>
        <p class="lead">Your academic progress and performance</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="api/gpa.php?action=export_csv" class="button-primary">Download History (CSV)</a>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="product-tile-light p-4 h-100 rounded-lg shadow-sm">
            <h3 class="tagline mb-4">Current Semester</h3>
            <?php if ($currentGPA): ?>
                <div class="d-flex align-items-baseline mb-4">
                    <span class="display-lg me-2"><?= $currentGPA['gpa'] ?></span>
                    <span class="body-strong opacity-50">/ 4.00</span>
                </div>
                <p class="body mb-4">Semester: <?= h($currentGPA['semester_name']) ?></p>
            <?php else: ?>
                <p class="lead text-muted">No GPA record for current semester.</p>
            <?php endif; ?>
            
            <h5 class="caption-strong mb-3">Courses & Grades</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <tbody>
                        <?php foreach ($currentGrades as $grade): ?>
                            <tr>
                                <td class="body py-2">
                                    <div class="body-strong"><?= h($grade['course_name']) ?></div>
                                    <div class="caption text-muted"><?= h($grade['code']) ?> (<?= h($grade['credits']) ?> Credits)</div>
                                </td>
                                <td class="text-end body-strong"><?= $grade['grade'] !== null ? $grade['grade'] : 'N/A' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($currentGrades)): ?>
                            <tr><td colspan="2" class="text-center text-muted py-3">No courses found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="product-tile-dark p-4 h-100 rounded-lg text-white">
            <h3 class="tagline mb-4">Cumulative GPA</h3>
            <div class="d-flex align-items-baseline mb-4">
                <span class="display-lg me-2 text-white"><?= $cumulativeGPA ?></span>
                <span class="body-strong text-white opacity-50">/ 4.00</span>
            </div>
            
            <h5 class="caption-strong mb-3 text-white opacity-75">GPA History Trend</h5>
            <div style="height: 250px;">
                <canvas id="gpaTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="store-utility-card">
            <h3 class="tagline mb-4">Semester History</h3>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="caption-strong">Semester</th>
                            <th class="caption-strong text-center">GPA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($gpaHistory as $record): ?>
                            <tr>
                                <td class="body"><?= h($record['semester_name']) ?></td>
                                <td class="body-strong text-center"><?= h($record['gpa']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($gpaHistory)): ?>
                            <tr><td colspan="2" class="text-center text-muted py-3">No history available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const gpaData = <?= json_encode($gpaHistory) ?>;
    $(document).ready(function() {
        if (gpaData.length > 0) {
            const ctx = document.getElementById('gpaTrendChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: gpaData.map(d => d.semester_name),
                    datasets: [{
                        label: 'GPA',
                        data: gpaData.map(d => d.gpa),
                        borderColor: '#2997ff',
                        backgroundColor: 'rgba(41, 151, 255, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2997ff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 4,
                            ticks: { color: 'rgba(255, 255, 255, 0.7)' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        x: {
                            ticks: { color: 'rgba(255, 255, 255, 0.7)' },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
