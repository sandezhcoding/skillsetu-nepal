<?php
$isDashboard = true;
$pageTitle = 'Employer Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('employer');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$epStmt = $pdo->prepare("SELECT * FROM employer_profiles WHERE user_id = ?");
$epStmt->execute([$uid]);
$emp = $epStmt->fetch();

$activeJobs = $pdo->prepare("SELECT COUNT(*) FROM job_listings WHERE employer_id = ? AND status = 'approved'");
$activeJobs->execute([$uid]);
$totalApps = $pdo->prepare("SELECT COUNT(*) FROM job_applications ja JOIN job_listings jl ON jl.id = ja.job_id WHERE jl.employer_id = ?");
$totalApps->execute([$uid]);
$shortlisted = $pdo->prepare("SELECT COUNT(*) FROM job_applications ja JOIN job_listings jl ON jl.id = ja.job_id WHERE jl.employer_id = ? AND ja.status = 'Shortlisted'");
$shortlisted->execute([$uid]);
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-3"><?= e($emp['company_name'] ?? current_user_name()) ?></h3>
    <?php if (($emp['verification_status'] ?? 'pending') !== 'verified'): ?>
      <div class="alert alert-warning small">Your organization is currently <strong><?= e(ucfirst($emp['verification_status'] ?? 'pending')) ?></strong>. An administrator must verify your company before new vacancies go live automatically.</div>
    <?php else: ?>
      <div class="alert alert-success small"><i class="bi bi-patch-check-fill me-1"></i><strong>Verified Employer</strong> &bull; Your approved listings appear directly in Student Ranked Jobs.</div>
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Active Vacancies</div><div class="kpi-value"><?= (int)$activeJobs->fetchColumn() ?></div></div></div>
      <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Total Applicants</div><div class="kpi-value"><?= (int)$totalApps->fetchColumn() ?></div></div></div>
      <div class="col-md-4"><div class="kpi-card"><div class="kpi-label">Shortlisted Candidates</div><div class="kpi-value text-success"><?= (int)$shortlisted->fetchColumn() ?></div></div></div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
