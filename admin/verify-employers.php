<?php
$isDashboard = true;
$pageTitle = 'Verify Employers';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['emp_user_id'], $_POST['action'])) {
    $eid = (int)$_POST['emp_user_id'];
    $act = $_POST['action'] === 'verified' ? 'verified' : 'rejected';
    $pdo->prepare("UPDATE employer_profiles SET verification_status = ?, verified_at = ? WHERE user_id = ?")
        ->execute([$act, $act === 'verified' ? date('Y-m-d H:i:s') : null, $eid]);
    add_notification($pdo, $eid, "Administrator updated your company verification status to: {$act}.");
    set_flash('success', "Employer status updated to {$act}.");
    redirect('admin/verify-employers.php');
}

$rows = $pdo->query("SELECT u.email, ep.* FROM employer_profiles ep JOIN users u ON u.id = ep.user_id ORDER BY FIELD(ep.verification_status,'pending','verified','rejected')")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Employer Verification Queue (TC-09)</h3>
    <div class="d-flex flex-column gap-3">
      <?php foreach ($rows as $r): ?>
      <div class="setu-card p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h6 class="fw-bold text-navy mb-1"><?= e($r['company_name']) ?> <span class="badge <?= $r['verification_status']==='verified'?'bg-success':'bg-warning text-dark' ?>"><?= e(ucfirst($r['verification_status'])) ?></span></h6>
          <div class="small text-secondary"><?= e($r['contact_person']) ?> &bull; <?= e($r['email']) ?> &bull; <?= e($r['location']) ?></div>
        </div>
        <div class="d-flex gap-2">
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="emp_user_id" value="<?= (int)$r['user_id'] ?>">
            <input type="hidden" name="action" value="verified">
            <button type="submit" class="btn btn-success btn-sm">Verify</button>
          </form>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="emp_user_id" value="<?= (int)$r['user_id'] ?>">
            <input type="hidden" name="action" value="rejected">
            <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
