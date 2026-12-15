<?php
$pageTitle = 'Jobs & Internships';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$q = trim($_GET['q'] ?? '');
$loc = trim($_GET['location'] ?? '');
$type = trim($_GET['type'] ?? '');
$jobs = [];

if ($pdo instanceof PDO) {
    $sql = "SELECT jl.*, ep.company_name, ep.location AS emp_loc
            FROM job_listings jl
            JOIN employer_profiles ep ON ep.user_id = jl.employer_id
            WHERE jl.status = 'approved'";
    $params = [];
    if ($q !== '') { $sql .= " AND (jl.title LIKE ? OR ep.company_name LIKE ? OR jl.description LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
    if ($loc !== '') { $sql .= " AND jl.location = ?"; $params[] = $loc; }
    if ($type !== '') { $sql .= " AND jl.opportunity_type = ?"; $params[] = $type; }
    $sql .= " ORDER BY jl.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $jobs = $stmt->fetchAll();
}
?>
<section class="inner-hero">
  <div class="container">
    <h1 class="fw-bold">IT Internships &amp; Entry-Level Jobs</h1>
    <p class="text-white-50 mb-0">Sign in as a Student to inspect personalized Job Match scores (J) and apply with one click.</p>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <form method="get" class="setu-card p-3 mb-4 row g-2 align-items-center">
      <div class="col-md-5"><input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search role, company, or keyword..."></div>
      <div class="col-md-3">
        <select name="location" class="form-select">
          <option value="">All Locations</option>
          <?php foreach (['Kathmandu','Lalitpur','Pokhara','Biratnagar','Remote'] as $l): ?>
            <option value="<?= $l ?>" <?= $loc===$l ? 'selected' : '' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="type" class="form-select">
          <option value="">All Types</option>
          <?php foreach (['Internship','Entry-Level Job','Remote Internship'] as $t): ?>
            <option value="<?= $t ?>" <?= $type===$t ? 'selected' : '' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-navy w-100" type="submit">Filter</button></div>
    </form>

    <div class="row g-4">
      <?php foreach ($jobs as $j):
        $match = (is_logged_in() && current_user_role()==='student') ? compute_job_match($pdo, current_user_id(), $j) : null;
      ?>
      <div class="col-md-6">
        <div class="setu-card p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
              <span class="badge bg-primary bg-opacity-10 text-primary mb-1"><?= e($j['opportunity_type']) ?></span>
              <h5 class="fw-bold text-navy mb-0"><?= e($j['title']) ?></h5>
              <small class="text-muted"><?= e($j['company_name']) ?> &bull; <?= e($j['location']) ?> &bull; <?= e($j['salary_range']) ?></small>
            </div>
            <?php if ($match): ?>
              <span class="badge bg-navy text-saffron fs-6"><?= $match['J'] ?>% Match</span>
            <?php endif; ?>
          </div>
          <p class="small text-secondary flex-grow-1"><?= e($j['description']) ?></p>
          <div class="small text-muted mb-3"><strong>Eligible Degrees:</strong> <?= e($j['eligible_degrees']) ?></div>
          <a href="<?= url('student/jobs.php') ?>" class="btn btn-saffron btn-sm">Apply via Student Portal</a>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($jobs)): ?>
        <div class="col-12"><div class="alert alert-light border text-center">No matching approved opportunities found.</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
