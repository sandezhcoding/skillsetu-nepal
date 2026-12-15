<?php
$isDashboard = true;
$pageTitle = 'Career Recommendations';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$recs = compute_career_recommendations($pdo, $uid);
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-1">Explainable Career Recommendations</h3>
    <p class="small text-secondary mb-4">Calculated deterministically in PHP using <code>C = &Sigma;(wᵢ &times; sᵢ) / &Sigma;wᵢ</code> from your MySQL skill profile (not an external AI black box).</p>

    <div class="row g-4">
      <?php foreach ($recs as $r): ?>
      <div class="col-md-6">
        <div class="setu-card p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h5 class="fw-bold text-navy mb-0"><?= e($r['career']['title']) ?></h5>
            <span class="badge bg-navy text-saffron fs-6"><?= $r['score'] ?>% Fit</span>
          </div>
          <p class="small text-secondary"><?= e($r['career']['description']) ?></p>
          <div class="small mb-2"><strong class="text-success">Matching:</strong> <?= !empty($r['matching']) ? e(implode(', ', $r['matching'])) : 'None yet' ?></div>
          <div class="small mb-3"><strong class="text-danger">Skill Gaps:</strong> <?= !empty($r['missing']) ? e(implode(', ', $r['missing'])) : 'All benchmarks met!' ?></div>
          <div class="mt-auto d-flex gap-2">
            <a href="<?= url('student/skill-gap.php?career=' . (int)$r['career']['id']) ?>" class="btn btn-outline-dark btn-sm">Inspect Skill Gaps</a>
            <a href="<?= url('student/roadmap.php?generate=' . (int)$r['career']['id']) ?>" class="btn btn-saffron btn-sm">Build Roadmap</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
