<?php
$isDashboard = true;
$pageTitle = 'Ranked Jobs & Internships';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();

// Apply handler with strict duplicate-application prevention (TC-07)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['apply_job_id'])) {
    $jid = (int)$_POST['apply_job_id'];
    $jStmt = $pdo->prepare("SELECT * FROM job_listings WHERE id = ? AND status = 'approved'");
    $jStmt->execute([$jid]);
    $job = $jStmt->fetch();
    if ($job) {
        $chk = $pdo->prepare("SELECT id FROM job_applications WHERE student_id = ? AND job_id = ?");
        $chk->execute([$uid, $jid]);
        if ($chk->fetch()) {
            set_flash('warning', 'You have already applied for this opportunity.');
        } else {
            $match = compute_job_match($pdo, $uid, $job);
            $pdo->prepare("INSERT INTO job_applications (job_id, student_id, match_score, cover_note, status) VALUES (?, ?, ?, ?, 'Submitted')")
                ->execute([$jid, $uid, $match['J'], trim($_POST['cover_note'] ?? '')]);
            add_notification($pdo, (int)$job['employer_id'], current_user_name() . " applied for {$job['title']} ({$match['J']}% Match).");
            set_flash('success', "Application submitted for {$job['title']}! Match score: {$match['J']}%.");
        }
    }
    redirect('student/jobs.php');
}

$jobsRaw = $pdo->query("SELECT jl.*, ep.company_name FROM job_listings jl JOIN employer_profiles ep ON ep.user_id = jl.employer_id WHERE jl.status = 'approved' ORDER BY jl.created_at DESC")->fetchAll();
$appliedStmt = $pdo->prepare("SELECT job_id FROM job_applications WHERE student_id = ?");
$appliedStmt->execute([$uid]);
$appliedIds = array_column($appliedStmt->fetchAll(), 'job_id');

$ranked = [];
foreach ($jobsRaw as $j) {
    $ranked[] = ['job' => $j, 'match' => compute_job_match($pdo, $uid, $j)];
}
usort($ranked, fn($a, $b) => $b['match']['J'] <=> $a['match']['J']);
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-1">Ranked Jobs &amp; Internships</h3>
    <p class="small text-secondary mb-4">Ranked via <code>J = 0.60S + 0.20E + 0.10L + 0.10P</code>. Match scores are configurable readiness indicators, not guaranteed hiring predictions.</p>

    <div class="row g-4">
      <?php foreach ($ranked as $row):
        $j = $row['job']; $m = $row['match'];
        $already = in_array($j['id'], $appliedIds);
      ?>
      <div class="col-md-6">
        <div class="setu-card p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
              <span class="badge bg-primary bg-opacity-10 text-primary mb-1"><?= e($j['opportunity_type']) ?></span>
              <h5 class="fw-bold text-navy mb-0"><?= e($j['title']) ?></h5>
              <small class="text-muted"><?= e($j['company_name']) ?> &bull; <?= e($j['location']) ?> &bull; <?= e($j['salary_range']) ?></small>
            </div>
            <div class="text-end">
              <span class="badge bg-navy text-saffron fs-6"><?= $m['J'] ?>% Match</span>
              <div class="small text-muted font-monospace" style="font-size:0.7rem;">S:<?= $m['S'] ?> E:<?= $m['E'] ?> L:<?= $m['L'] ?> P:<?= $m['P'] ?></div>
            </div>
          </div>
          <p class="small text-secondary flex-grow-1"><?= e($j['description']) ?></p>
          <div class="small mb-3">
            <strong>Eligibility:</strong> <?= e($j['eligible_degrees']) ?>
            <?= $m['eligible'] ? '<span class="text-success fw-semibold ms-1">(Eligible)</span>' : '<span class="text-danger fw-semibold ms-1">(Check Degree)</span>' ?>
          </div>
          <?php if ($already): ?>
            <button class="btn btn-success btn-sm w-100" disabled>Already Applied &check;</button>
          <?php else: ?>
            <form method="post" class="d-flex gap-2">
              <?= csrf_field() ?>
              <input type="hidden" name="apply_job_id" value="<?= (int)$j['id'] ?>">
              <input type="text" name="cover_note" class="form-control form-control-sm" placeholder="Short cover note (optional)">
              <button type="submit" class="btn btn-saffron btn-sm px-3 text-nowrap">Apply Now</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
