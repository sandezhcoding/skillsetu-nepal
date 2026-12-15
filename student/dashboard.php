<?php
$isDashboard = true;
$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$readiness = compute_readiness_indicator($pdo, $uid);
$careers = compute_career_recommendations($pdo, $uid);
$topCareer = $careers[0] ?? null;

$attStmt = $pdo->prepare("SELECT COUNT(*) FROM assessment_attempts WHERE student_id = ?");
$attStmt->execute([$uid]);
$attemptCount = (int)$attStmt->fetchColumn();

$appStmt = $pdo->prepare("SELECT ja.*, jl.title, ep.company_name FROM job_applications ja JOIN job_listings jl ON jl.id = ja.job_id JOIN employer_profiles ep ON ep.user_id = jl.employer_id WHERE ja.student_id = ? ORDER BY ja.applied_at DESC LIMIT 4");
$appStmt->execute([$uid]);
$recentApps = $appStmt->fetchAll();

$notifStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 4");
$notifStmt->execute([$uid]);
$notifs = $notifStmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
      <div>
        <h3 class="fw-bold text-navy mb-0">Welcome, <?= e(current_user_name()) ?></h3>
        <small class="text-secondary">Readiness Indicator Formula: <code>R = 0.50S + 0.25P + 0.15E + 0.10X</code></small>
      </div>
      <a href="<?= url('student/assessment.php') ?>" class="btn btn-saffron btn-sm px-3"><i class="bi bi-play-fill me-1"></i>Take Assessment</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-label">Readiness Score (R)</div>
          <div class="kpi-value"><?= $readiness['R'] ?><span class="fs-6 text-muted">/100</span></div>
          <small class="text-success">S:<?= $readiness['S'] ?> &bull; P:<?= $readiness['P'] ?> &bull; E:<?= $readiness['E'] ?> &bull; X:<?= $readiness['X'] ?></small>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-label">Top Career Fit (C)</div>
          <div class="fw-bold fs-5 text-navy mt-1"><?= $topCareer ? e($topCareer['career']['title']) : 'Update Skills' ?></div>
          <small class="text-primary fw-semibold"><?= $topCareer ? $topCareer['score'] . '% Compatibility' : 'No skills rated yet' ?></small>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-label">Completed Assessments</div>
          <div class="kpi-value"><?= $attemptCount ?></div>
          <small class="text-secondary">Server-validated attempts</small>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
          <div class="kpi-label">Portfolio Projects</div>
          <div class="kpi-value"><?= $readiness['projects'] ?></div>
          <small class="text-secondary">Visible to employers</small>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="setu-card p-4 h-100">
          <h6 class="fw-bold text-navy mb-3">Career Compatibility Ranking (Top 6)</h6>
          <div class="chart-box">
            <canvas id="studentCareerChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="setu-card p-4 mb-4">
          <h6 class="fw-bold text-navy mb-3">Recent Applications</h6>
          <?php if (empty($recentApps)): ?>
            <p class="small text-secondary mb-0">You have not applied for any jobs yet. <a href="<?= url('student/jobs.php') ?>">Browse ranked opportunities</a>.</p>
          <?php else: foreach ($recentApps as $a): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
              <div><strong><?= e($a['title']) ?></strong><div class="text-muted"><?= e($a['company_name']) ?> &bull; <?= (int)$a['match_score'] ?>% Match</div></div>
              <span class="badge bg-info text-dark"><?= e($a['status']) ?></span>
            </div>
          <?php endforeach; endif; ?>
        </div>
        <div class="setu-card p-4">
          <h6 class="fw-bold text-navy mb-3">Notifications</h6>
          <?php if (empty($notifs)): ?>
            <p class="small text-secondary mb-0">No notifications yet.</p>
          <?php else: foreach ($notifs as $n): ?>
            <div class="small py-2 border-bottom text-secondary"><i class="bi bi-bell text-saffron me-1"></i><?= e($n['message']) ?></div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const ctx = document.getElementById('studentCareerChart');
  const labels = <?= json_encode(array_map(fn($x) => $x['career']['title'], array_slice($careers, 0, 6))) ?>;
  const scores = <?= json_encode(array_map(fn($x) => $x['score'], array_slice($careers, 0, 6))) ?>;
  if (ctx && window.Chart) {
    new Chart(ctx, {
      type: 'bar',
      data: { labels, datasets: [{ label: 'Compatibility (%)', data: scores, backgroundColor: '#102B50', borderRadius: 8 }] },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } }, plugins: { legend: { display: false } } }
    });
  }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
