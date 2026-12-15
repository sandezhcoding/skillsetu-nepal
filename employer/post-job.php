<?php
$isDashboard = true;
$pageTitle = 'Post a Vacancy';
require_once __DIR__ . '/../includes/header.php';
require_role('employer');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$skills = $pdo->query("SELECT * FROM skills ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $epStmt = $pdo->prepare("SELECT verification_status FROM employer_profiles WHERE user_id = ?");
    $epStmt->execute([$uid]);
    $status = ($epStmt->fetchColumn() === 'verified') ? 'approved' : 'pending';

    $pdo->prepare("INSERT INTO job_listings (employer_id, title, opportunity_type, location, salary_range, eligible_degrees, description, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute([
            $uid,
            trim($_POST['title'] ?? ''),
            $_POST['opportunity_type'] ?? 'Internship',
            trim($_POST['location'] ?? 'Kathmandu'),
            trim($_POST['salary_range'] ?? 'Negotiable'),
            trim($_POST['eligible_degrees'] ?? 'BCA, BIT, BSc CSIT'),
            trim($_POST['description'] ?? ''),
            $status
        ]);
    $jobId = (int)$pdo->lastInsertId();
    $selSkills = $_POST['skill_ids'] ?? [];
    $jsIns = $pdo->prepare("INSERT IGNORE INTO job_skills (job_id, skill_id, min_proficiency) VALUES (?, ?, 70)");
    foreach ($selSkills as $sid) { $jsIns->execute([$jobId, (int)$sid]); }

    set_flash('success', $status === 'approved' ? 'Vacancy published live!' : 'Vacancy submitted for admin moderation.');
    redirect('employer/manage-jobs.php');
}
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Post a New Vacancy</h3>
    <div class="setu-card p-4" style="max-width:760px;">
      <form method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-8"><label class="form-label small fw-semibold">Job / Internship Title</label><input type="text" name="title" required class="form-control"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Type</label>
          <select name="opportunity_type" class="form-select"><option>Internship</option><option>Entry-Level Job</option><option>Remote Internship</option></select>
        </div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" value="Kathmandu" required class="form-control"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Salary / Stipend</label><input type="text" name="salary_range" value="NPR 20,000 - 35,000" required class="form-control"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Eligible Degrees</label><input type="text" name="eligible_degrees" value="BCA, BIT, BSc CSIT" required class="form-control"></div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Required Skills (Select multiple)</label>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($skills as $sk): ?>
              <label class="btn btn-sm btn-outline-secondary"><input type="checkbox" name="skill_ids[]" value="<?= (int)$sk['id'] ?>" class="me-1"><?= e($sk['name']) ?></label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12"><label class="form-label small fw-semibold">Role Description</label><textarea name="description" rows="4" required class="form-control"></textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-saffron px-4">Publish Vacancy</button></div>
      </form>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
