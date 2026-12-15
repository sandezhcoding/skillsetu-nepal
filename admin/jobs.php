<?php
$isDashboard = true;
$pageTitle = 'Moderate Job Listings';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['job_id'], $_POST['status'])) {
    $st = in_array($_POST['status'], ['approved','rejected','closed'], true) ? $_POST['status'] : 'pending';
    $pdo->prepare("UPDATE job_listings SET status = ? WHERE id = ?")->execute([$st, (int)$_POST['job_id']]);
    set_flash('success', "Listing status updated to {$st}.");
    redirect('admin/jobs.php');
}
$jobs = $pdo->query("SELECT jl.*, ep.company_name FROM job_listings jl JOIN employer_profiles ep ON ep.user_id = jl.employer_id ORDER BY jl.created_at DESC")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Moderate Job Listings</h3>
    <div class="setu-card p-4">
      <div class="table-responsive">
        <table class="table small align-middle mb-0">
          <thead><tr><th>Title</th><th>Company</th><th>Location</th><th>Status</th><th>Moderate</th></tr></thead>
          <tbody>
            <?php foreach ($jobs as $j): ?>
            <tr>
              <td class="fw-semibold"><?= e($j['title']) ?></td>
              <td><?= e($j['company_name']) ?></td>
              <td><?= e($j['location']) ?></td>
              <td><span class="badge <?= $j['status']==='approved'?'bg-success':'bg-warning text-dark' ?>"><?= e(ucfirst($j['status'])) ?></span></td>
              <td class="d-flex gap-1">
                <form method="post"><?= csrf_field() ?><input type="hidden" name="job_id" value="<?= (int)$j['id'] ?>"><input type="hidden" name="status" value="approved"><button class="btn btn-success btn-sm py-0 px-2">Approve</button></form>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="job_id" value="<?= (int)$j['id'] ?>"><input type="hidden" name="status" value="rejected"><button class="btn btn-outline-danger btn-sm py-0 px-2">Reject</button></form>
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
