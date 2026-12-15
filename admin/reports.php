<?php
$isDashboard = true;
$pageTitle = 'Platform Reports';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

$stats = [
  'Students' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
  'Employers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='employer'")->fetchColumn(),
  'Active Jobs' => (int)$pdo->query("SELECT COUNT(*) FROM job_listings WHERE status='approved'")->fetchColumn(),
  'Assessments Taken' => (int)$pdo->query("SELECT COUNT(*) FROM assessment_attempts")->fetchColumn(),
  'Applications' => (int)$pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn(),
];
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Platform Analytics &amp; Reports</h3>
    <div class="setu-card p-4">
      <div class="chart-box">
        <canvas id="adminReportChart"></canvas>
      </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      const ctx = document.getElementById('adminReportChart');
      if (ctx && window.Chart) {
        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: <?= json_encode(array_keys($stats)) ?>,
            datasets: [{ label: 'Platform Count', data: <?= json_encode(array_values($stats)) ?>, backgroundColor: ['#07152E','#102B50','#F59E0B','#D6AD55','#16A36A'], borderRadius: 8 }]
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
      }
    });
    </script>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
