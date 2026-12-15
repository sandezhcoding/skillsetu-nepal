<?php
$isDashboard = true;
$pageTitle = 'Assessment Results';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$stmt = $pdo->prepare("SELECT aa.*, a.title FROM assessment_attempts aa JOIN assessments a ON a.id = aa.assessment_id WHERE aa.student_id = ? ORDER BY aa.attempted_at DESC");
$stmt->execute([$uid]);
$attempts = $stmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Assessment Attempt History</h3>
    <div class="setu-card p-4">
      <?php if (empty($attempts)): ?>
        <p class="text-secondary mb-0">No attempts recorded yet. <a href="<?= url('student/assessment.php') ?>">Take your first assessment</a>.</p>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Assessment</th><th>Correct</th><th>Score</th><th>Date</th></tr></thead>
          <tbody>
            <?php foreach ($attempts as $at): ?>
            <tr>
              <td class="fw-semibold"><?= e($at['title']) ?></td>
              <td><?= (int)$at['correct_count'] ?> / <?= (int)$at['total_questions'] ?></td>
              <td><span class="badge <?= $at['score_percent']>=70 ? 'bg-success' : 'bg-warning text-dark' ?>"><?= (int)$at['score_percent'] ?>%</span></td>
              <td class="small text-muted"><?= e($at['attempted_at']) ?></td>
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
