<?php
$isDashboard = true;
$pageTitle = 'Review Applicants';
require_once __DIR__ . '/../includes/header.php';
require_role('employer');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['app_id'], $_POST['status'])) {
    $allowed = ['Submitted', 'Under Review', 'Shortlisted', 'Rejected', 'Accepted'];
    $newStatus = $_POST['status'];
    if (in_array($newStatus, $allowed, true)) {
        // Verify applicant belongs to a vacancy owned by THIS employer
        $chk = $pdo->prepare("SELECT ja.student_id, jl.title FROM job_applications ja JOIN job_listings jl ON jl.id = ja.job_id WHERE ja.id = ? AND jl.employer_id = ?");
        $chk->execute([(int)$_POST['app_id'], $uid]);
        if ($row = $chk->fetch()) {
            $pdo->prepare("UPDATE job_applications SET status = ? WHERE id = ?")->execute([$newStatus, (int)$_POST['app_id']]);
            add_notification($pdo, (int)$row['student_id'], "Your application for {$row['title']} is now: {$newStatus}.");
            set_flash('success', "Applicant status updated to {$newStatus}.");
        }
    }
    redirect('employer/applicants.php');
}

$stmt = $pdo->prepare("
    SELECT ja.*, jl.title AS job_title, u.full_name, u.email, sp.college, sp.degree, sp.semester
    FROM job_applications ja
    JOIN job_listings jl ON jl.id = ja.job_id
    JOIN users u ON u.id = ja.student_id
    LEFT JOIN student_profiles sp ON sp.user_id = u.id
    WHERE jl.employer_id = ?
    ORDER BY ja.match_score DESC, ja.applied_at DESC
");
$stmt->execute([$uid]);
$applicants = $stmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Applicant Review Queue</h3>
    <div class="d-flex flex-column gap-3">
      <?php if (empty($applicants)): ?>
        <div class="setu-card p-4 text-secondary">No applicants for your vacancies yet.</div>
      <?php else: foreach ($applicants as $ap):
        $pStmt = $pdo->prepare("SELECT title, tech_stack, repo_url FROM student_projects WHERE student_id = ?");
        $pStmt->execute([$ap['student_id']]);
        $projs = $pStmt->fetchAll();
      ?>
      <div class="setu-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
          <div>
            <h5 class="fw-bold text-navy mb-1"><?= e($ap['full_name']) ?> <span class="badge bg-navy text-saffron ms-1"><?= (int)$ap['match_score'] ?>% Match</span></h5>
            <div class="small text-secondary mb-2">Role: <strong><?= e($ap['job_title']) ?></strong> &bull; <?= e($ap['degree']) ?> Sem <?= (int)$ap['semester'] ?> &bull; <?= e($ap['college']) ?></div>
            <?php if ($ap['cover_note']): ?><p class="small bg-light p-2 rounded mb-2"><?= e($ap['cover_note']) ?></p><?php endif; ?>
            <?php if (!empty($projs)): ?>
              <div class="small"><strong>Portfolio Projects:</strong>
                <?php foreach ($projs as $pr): ?><span class="badge bg-light text-dark border me-1"><?= e($pr['title']) ?></span><?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
          <form method="post" class="d-flex align-items-start gap-2">
            <?= csrf_field() ?>
            <input type="hidden" name="app_id" value="<?= (int)$ap['id'] ?>">
            <select name="status" class="form-select form-select-sm">
              <?php foreach (['Submitted','Under Review','Shortlisted','Rejected','Accepted'] as $st): ?>
                <option value="<?= $st ?>" <?= $ap['status']===$st?'selected':'' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-navy btn-sm">Update</button>
          </form>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
