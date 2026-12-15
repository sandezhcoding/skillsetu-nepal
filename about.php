<?php
$pageTitle = 'About & Setu Vision';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="inner-hero">
  <div class="container">
    <h1 class="fw-bold">About SkillSetu Nepal</h1>
    <p class="text-white-50 mb-0">Bridging academic IT education and real-world employment readiness across Nepal.</p>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-4 align-items-center mb-5">
      <div class="col-lg-6">
        <img src="<?= url('assets/images/hero/ramsetu-bridge.jpg') ?>" alt="Ram Setu to SkillSetu conceptual career bridge" class="img-fluid rounded-4 shadow">
      </div>
      <div class="col-lg-6">
        <span class="section-kicker">The Setu Inspiration</span>
        <h2 class="fw-bold text-navy">From Ram Setu to SkillSetu</h2>
        <p class="text-secondary">In Sanskrit and Nepali, <strong>Setu (सेतु)</strong> means a purposeful bridge built across a vast divide. Inspired by the discipline and precision of Ram Setu—where each stone was laid with intent—SkillSetu Nepal connects BCA, BIT, and BSc CSIT students to internships and IT careers through measurable skills, transparent scoring, and verified portfolios.</p>
        <p class="text-secondary mb-0">Built without paid external AI APIs, every recommendation uses auditable PHP formulas backed by a normalized MySQL relational database.</p>
      </div>
    </div>

    <div class="setu-card p-4 p-md-5">
      <div class="d-flex flex-column flex-md-row align-items-center gap-4 pb-4 mb-4 border-bottom">
        <div class="bg-black p-2 rounded-3 border border-warning">
          <img src="<?= url('assets/images/logo/college-logo.png') ?>" alt="Ambition Guru College Logo" width="72" height="72">
        </div>
        <div>
          <h3 class="fw-bold text-navy mb-1"><?= e(APP_COLLEGE) ?></h3>
          <p class="text-secondary mb-0"><?= e(APP_UNIVERSITY) ?> &bull; Department of Computer Application &bull; <?= e(APP_PROGRAM) ?></p>
        </div>
      </div>
      <h5 class="fw-bold text-navy mb-3">Project Development Team</h5>
      <div class="row g-3">
        <div class="col-md-4"><div class="p-3 bg-light rounded-3"><strong>Sandesh Kumar Kalwar</strong><div class="small text-secondary">BCA 5th Semester &bull; Full-Stack &amp; Scoring Engines</div></div></div>
        <div class="col-md-4"><div class="p-3 bg-light rounded-3"><strong>Dipesh Saud</strong><div class="small text-secondary">BCA 5th Semester &bull; Database &amp; Employer Portal</div></div></div>
        <div class="col-md-4"><div class="p-3 bg-light rounded-3"><strong>Tejaswi Bhattarai</strong><div class="small text-secondary">BCA 5th Semester &bull; UI/UX, Assessments &amp; Roadmaps</div></div></div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
