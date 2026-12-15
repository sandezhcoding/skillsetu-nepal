<?php
$isDashboard = true;
$pageTitle = 'Company Profile';
require_once __DIR__ . '/../includes/header.php';
require_role('employer');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $website = trim($_POST['website'] ?? '');
    if (!is_valid_url($website)) $website = '';
    $pdo->prepare("UPDATE employer_profiles SET company_name = ?, contact_person = ?, description = ?, website = ?, location = ? WHERE user_id = ?")
        ->execute([trim($_POST['company_name'] ?? ''), trim($_POST['contact_person'] ?? ''), trim($_POST['description'] ?? ''), $website, trim($_POST['location'] ?? ''), $uid]);
    $_SESSION['user_name'] = trim($_POST['company_name'] ?? current_user_name());
    set_flash('success', 'Company profile updated.');
    redirect('employer/profile.php');
}
$ep = $pdo->prepare("SELECT * FROM employer_profiles WHERE user_id = ?");
$ep->execute([$uid]);
$emp = $ep->fetch();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Company Profile</h3>
    <div class="setu-card p-4" style="max-width:700px;">
      <form method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6"><label class="form-label small fw-semibold">Company Name</label><input type="text" name="company_name" value="<?= e($emp['company_name']) ?>" required class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Contact Person</label><input type="text" name="contact_person" value="<?= e($emp['contact_person']) ?>" required class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" value="<?= e($emp['location']) ?>" required class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Website</label><input type="url" name="website" value="<?= e($emp['website']) ?>" class="form-control"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" rows="4" class="form-control"><?= e($emp['description']) ?></textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-navy px-4">Update Company Profile</button></div>
      </form>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
