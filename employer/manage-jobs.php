<?php
$isDashboard = true;
$pageTitle = 'Manage Vacancies';
require_once __DIR__ . '/../includes/header.php';
require_role('employer');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['close_job_id'])) {
    // Strictly scoped to this employer's user_id
    $pdo->prepare("UPDATE job_listings SET status = 'closed' WHERE id = ? AND employer_id = ?")->execute([(int)$_POST['close_job_id'], $uid]);
    set_flash('info', 'Vacancy closed.');
    redirect('employer/manage-jobs.php');
}

$stmt = $pdo->prepare("SELECT * FROM job_listings WHERE employer_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$jobs = $stmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold text-navy mb-0">Manage Your Vacancies</h3>
      <a href="<?= url('employer/post-job.php') ?>" class="btn btn-saffron btn-sm">+ Post Vacancy</a>
    </div>
    <div class="setu-card p-4">
      <div class="table-responsive">
        <table class="table align-middle small mb-0">
          <thead><tr><th>Title</th><th>Type</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($jobs as $j): ?>
            <tr>
              <td class="fw-semibold"><?= e($j['title']) ?></td>
              <td><?= e($j['opportunity_type']) ?></td>
              <td><?= e($j['location']) ?></td>
              <td><span class="badge bg-secondary"><?= e(ucfirst($j['status'])) ?></span></td>
              <td>
                <?php if ($j['status'] !== 'closed'): ?>
                <form method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="close_job_id" value="<?= (int)$j['id'] ?>">
                  <button class="btn btn-outline-danger btn-sm py-0 px-2">Close</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
