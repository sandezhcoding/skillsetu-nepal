<?php
$isDashboard = true;
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

$cntStudents  = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$cntEmployers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='employer'")->fetchColumn();
$cntJobs      = (int)$pdo->query("SELECT COUNT(*) FROM job_listings")->fetchColumn();
$cntApps      = (int)$pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Administrator Control Center</h3>
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3"><div class="kpi-card"><div class="kpi-label">Students</div><div class="kpi-value"><?= $cntStudents ?></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="kpi-card"><div class="kpi-label">Employers</div><div class="kpi-value"><?= $cntEmployers ?></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="kpi-card"><div class="kpi-label">Job Listings</div><div class="kpi-value"><?= $cntJobs ?></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="kpi-card"><div class="kpi-label">Applications</div><div class="kpi-value"><?= $cntApps ?></div></div></div>
    </div>
    <div class="setu-card p-4">
      <h6 class="fw-bold text-navy mb-3">Quick Governance Actions</h6>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= url('admin/verify-employers.php') ?>" class="btn btn-saffron btn-sm">Verify Pending Employers</a>
        <a href="<?= url('admin/jobs.php') ?>" class="btn btn-navy btn-sm">Moderate Job Listings</a>
        <a href="<?= url('admin/skills.php') ?>" class="btn btn-outline-dark btn-sm">Manage Skill Catalogue</a>
        <a href="<?= url('admin/reports.php') ?>" class="btn btn-outline-dark btn-sm">View Analytics Reports</a>
      </div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
