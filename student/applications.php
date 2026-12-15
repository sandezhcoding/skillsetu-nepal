<?php
$isDashboard = true;
$pageTitle = 'My Applications';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$stmt = $pdo->prepare("SELECT ja.*, jl.title, jl.location, jl.opportunity_type, ep.company_name FROM job_applications ja JOIN job_listings jl ON jl.id = ja.job_id JOIN employer_profiles ep ON ep.user_id = jl.employer_id WHERE ja.student_id = ? ORDER BY ja.applied_at DESC");
$stmt->execute([$uid]);
$apps = $stmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">My Job Applications</h3>
    <div class="setu-card p-4">
      <?php if (empty($apps)): ?>
        <p class="text-secondary mb-0">No applications yet. <a href="<?= url('student/jobs.php') ?>">Explore opportunities</a>.</p>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0 small">
          <thead><tr><th>Role</th><th>Employer</th><th>Match</th><th>Status</th><th>Applied</th></tr></thead>
          <tbody>
            <?php foreach ($apps as $a): ?>
            <tr>
              <td class="fw-semibold"><?= e($a['title']) ?></td>
              <td><?= e($a['company_name']) ?> (<?= e($a['location']) ?>)</td>
              <td><span class="badge bg-navy text-saffron"><?= (int)$a['match_score'] ?>%</span></td>
              <td><span class="badge bg-info text-dark"><?= e($a['status']) ?></span></td>
              <td class="text-muted"><?= e($a['applied_at']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
