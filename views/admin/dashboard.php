<?php
$pageTitle = 'Dashboard';
$activeNav = 'admin.dashboard';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h4>
    <span class="text-muted small">Welcome, <?= e($_SESSION['name']) ?></span>
</div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label' => 'Students',   'value' => $stats['students'],   'icon' => 'bi-people-fill',       'color' => 'success'],
        ['label' => 'Professors', 'value' => $stats['professors'],  'icon' => 'bi-person-badge-fill',  'color' => 'primary'],
        ['label' => 'Semesters',  'value' => $stats['semesters'],   'icon' => 'bi-calendar3',          'color' => 'warning'],
        ['label' => 'Courses',    'value' => $stats['courses'],     'icon' => 'bi-journal-text',       'color' => 'info'],
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-<?= $c['color'] ?> bg-opacity-15"
                     style="width:52px;height:52px;font-size:1.5rem;">
                    <i class="<?= $c['icon'] ?> text-<?= $c['color'] ?>"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold"><?= $c['value'] ?></div>
                    <div class="text-muted small"><?= $c['label'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Avg GPA per semester chart -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold border-0 pt-3">
        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Average GPA per Semester
    </div>
    <div class="card-body">
        <?php if (empty($avgGpa)): ?>
            <p class="text-muted small">No GPA data yet.</p>
        <?php else: ?>
        <canvas id="gpaChart" height="80"></canvas>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const labels = <?= json_encode(array_map(fn($r) => $r['label'] . ' ' . $r['academic_year'], $avgGpa)) ?>;
            const data   = <?= json_encode(array_column($avgGpa, 'avg_gpa')) ?>;
            const ctx = document.getElementById('gpaChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Average GPA',
                        data,
                        backgroundColor: 'rgba(13,110,253,0.6)',
                        borderColor: 'rgba(13,110,253,1)',
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    scales: { y: { beginAtZero: true, max: 4 } },
                    plugins: { legend: { display: false } }
                }
            });
        });
        </script>
        <?php endif; ?>
    </div>
</div>

<?php
$extraScripts = ['https://cdn.jsdelivr.net/npm/chart.js'];
include __DIR__ . '/../layout/footer.php';
?>