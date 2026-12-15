<?php
$pageTitle = 'Intelligent Career Guidance & Skill Assessment Platform';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Pull live Careers and Approved Opportunities from MySQL (with graceful fallback if DB not yet imported)
$careersList = [];
$jobsList = [];
if ($pdo instanceof PDO) {
    try {
        $careersList = $pdo->query("
            SELECT cp.*, GROUP_CONCAT(s.name ORDER BY cs.weight DESC SEPARATOR ', ') AS req_skills
            FROM career_paths cp
            LEFT JOIN career_skills cs ON cs.career_id = cp.id
            LEFT JOIN skills s ON s.id = cs.skill_id
            GROUP BY cp.id
            ORDER BY cp.id ASC
            LIMIT 10
        ")->fetchAll();

        $jobsList = $pdo->query("
            SELECT jl.*, ep.company_name, ep.verification_status,
                   GROUP_CONCAT(s.name SEPARATOR ', ') AS req_skills
            FROM job_listings jl
            JOIN employer_profiles ep ON ep.user_id = jl.employer_id
            LEFT JOIN job_skills js ON js.job_id = jl.id
            LEFT JOIN skills s ON s.id = js.skill_id
            WHERE jl.status = 'approved'
            GROUP BY jl.id
            ORDER BY jl.created_at DESC
            LIMIT 6
        ")->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}
?>

<!-- SECTION 1: CINEMATIC HERO (LORD RAM-SITA, HANUMAN FLYING, DIVINE DHANUSH) -->
<section id="home" class="hero-section">
  <img src="<?= url('assets/images/hero/ayodhya-hero.jpg') ?>" alt="Royal Ayodhya Sunrise inspired Lord Ram and Sita visual composition" class="hero-bg-img">
  <div class="hero-overlay"></div>

  <!-- Divine Atmosphere, Distant Hanuman Glide & Lord Ram Dhanush Light Trail -->
  <div class="hero-atmosphere" aria-hidden="true">
    <span class="gold-particle" style="top:22%; left:18%;"></span>
    <span class="gold-particle" style="top:38%; left:42%;"></span>
    <span class="gold-particle" style="top:64%; left:28%;"></span>
    <span class="gold-particle" style="top:26%; left:72%;"></span>
    <span class="gold-particle" style="top:52%; left:62%;"></span>

    <!-- Graceful Distant Hanuman Flying Silhouette with Flowing Cloth & Golden Trail -->
    <svg class="hanuman-sky-layer" viewBox="0 0 240 80" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="hanumanTrail" x1="0" y1="40" x2="180" y2="40" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stop-color="#F59E0B" stop-opacity="0"/>
          <stop offset="65%" stop-color="#D6AD55" stop-opacity="0.45"/>
          <stop offset="100%" stop-color="#FFF3C4" stop-opacity="0.9"/>
        </linearGradient>
      </defs>
      <path d="M5 46 Q70 36 168 38" stroke="url(#hanumanTrail)" stroke-width="3" stroke-linecap="round"/>
      <path d="M20 52 Q85 45 162 43" stroke="url(#hanumanTrail)" stroke-width="1.5" stroke-linecap="round" opacity="0.6"/>
      <!-- Graceful flying silhouette -->
      <path d="M168 37 C176 33, 186 32, 195 35 C200 37, 206 34, 211 33 C206 39, 198 42, 190 43 C182 44, 173 46, 162 44 Z" fill="#FDE68A" opacity="0.88"/>
      <circle cx="195" cy="31" r="3.4" fill="#FEF3C7"/>
      <!-- Flowing saffron cloth -->
      <path d="M174 42 C164 47, 152 49, 140 46 C152 44, 162 40, 173 39 Z" fill="#F59E0B" opacity="0.78"/>
    </svg>

    <!-- Lord Ram's Divine Dhanush Bow & Golden Arrow Release -->
    <svg class="dhanush-stage" viewBox="0 0 460 150" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="arrowTrailGrad" x1="360" y1="88" x2="20" y2="38" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stop-color="#FEF3C4" stop-opacity="0.95"/>
          <stop offset="50%" stop-color="#F59E0B" stop-opacity="0.75"/>
          <stop offset="100%" stop-color="#F59E0B" stop-opacity="0"/>
        </linearGradient>
      </defs>
      <!-- Golden Flight Trail -->
      <path class="dhanush-trail" d="M368 88 Q210 64 15 35" stroke="url(#arrowTrailGrad)" stroke-width="3.5" stroke-linecap="round"/>
      <!-- Subtle Bow Arc -->
      <path d="M372 34 C346 66, 346 110, 372 140" stroke="#D6AD55" stroke-width="3" stroke-linecap="round" opacity="0.78"/>
      <line x1="372" y1="34" x2="372" y2="140" stroke="#FDE68A" stroke-width="1" opacity="0.45"/>
      <!-- Energy Gather Halo -->
      <circle class="dhanush-energy" cx="356" cy="88" r="14" fill="#F59E0B" opacity="0.5"/>
      <!-- Divine Arrow -->
      <g class="dhanush-arrow-group">
        <line x1="322" y1="88" x2="382" y2="88" stroke="#FEF3C4" stroke-width="2.6" stroke-linecap="round"/>
        <polygon points="314,88 326,83 326,93" fill="#F59E0B"/>
      </g>
    </svg>
  </div>

  <div class="container hero-content">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="hero-badge mb-3">
          <i class="bi bi-stars"></i>
          <span><?= e(APP_COLLEGE) ?> &bull; BCA 5th Semester Platform</span>
        </div>
        <h1 class="hero-title mb-3">
          Your Skills. <span class="text-saffron">Your Future.</span><br>Your Opportunity.
        </h1>
        <p class="hero-subtitle mb-4">
          Discover your strengths, identify skill gaps, build practical experience, and connect with career opportunities through one intelligent platform designed for IT students in Nepal.
        </p>

        <div class="d-flex flex-wrap gap-3 mb-4">
          <a href="<?= url('careers.php') ?>" class="btn btn-saffron btn-lg px-4">
            <i class="bi bi-compass me-2"></i>Explore Careers
          </a>
          <a href="<?= url('register.php') ?>" class="btn btn-outline-light btn-lg px-4">
            <i class="bi bi-rocket-takeoff me-2"></i>Get Started
          </a>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 small text-white-50">
          <button type="button" id="toggleMotionBtn" class="btn btn-sm btn-outline-light bg-white bg-opacity-10 border-white border-opacity-25 rounded-pill px-3" aria-pressed="false">
            <i class="bi bi-pause-circle me-1"></i>Pause Motion
          </button>
          <button type="button" id="replayDhanushBtn" class="btn btn-sm btn-outline-light bg-white bg-opacity-10 border-white border-opacity-25 rounded-pill px-3">
            <i class="bi bi-arrow-clockwise me-1"></i>Replay Divine Sequence
          </button>
          <span><i class="bi bi-shield-check text-gold me-1"></i>Zero Paid AI APIs &bull; 100% Explainable PHP Scoring</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 2: PLATFORM OVERVIEW (5 STAGES) -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="text-center max-w-2xl mx-auto mb-5">
      <span class="section-kicker">Platform Overview</span>
      <h2 class="fw-bold text-navy display-6">One Platform. Your Complete Career Journey.</h2>
      <p class="text-secondary mt-2">Like a strong Setu spanning academic theory and industry employment, SkillSetu Nepal guides IT students across five connected milestones.</p>
    </div>

    <div class="row g-4">
      <?php
      $stages = [
        ['1', 'Profile', 'bi-person-vcard', 'Record your BCA/BIT/BSc CSIT academic profile, location, and career goals.'],
        ['2', 'Assess', 'bi-clipboard2-check', 'Complete timed technical and soft-skill MCQ assessments scored on the server.'],
        ['3', 'Analyze', 'bi-graph-up-arrow', 'Receive weighted Career Compatibility (C) and exact Skill-Gap (G) diagnostics.'],
        ['4', 'Prepare', 'bi-signpost-split', 'Follow prioritized learning roadmaps and build a verified project portfolio.'],
        ['5', 'Apply', 'bi-briefcase', 'Compare ranked Job Match scores (J) and apply to verified Nepali employers.'],
      ];
      foreach ($stages as $st): ?>
      <div class="col-md-6 col-lg">
        <div class="setu-card p-4 h-100 text-center">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="stage-num"><?= $st[0] ?></span>
            <i class="bi <?= $st[2] ?> fs-4 text-navy"></i>
          </div>
          <h5 class="fw-bold text-navy"><?= $st[1] ?></h5>
          <p class="small text-secondary mb-0"><?= $st[3] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 3: CORE FEATURES -->
<section id="features" class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-kicker">Core Platform Modules</span>
      <h2 class="fw-bold text-navy">Engineered for Students, Employers &amp; Admins</h2>
    </div>
    <div class="row g-4">
      <?php
      $features = [
        ['bi-stopwatch', 'Skill Assessment', 'Structured server-validated MCQ assessments with live countdown timers and attempt logs.', 'student/assessment.php'],
        ['bi-compass', 'Intelligent Career Guidance', 'Transparent weighted formula C = Σ(wᵢ × sᵢ) / Σwᵢ ranking 10 IT career paths.', 'student/career-recommendations.php'],
        ['bi-bar-chart-steps', 'Skill-Gap Analysis', 'Deterministic deficit calculation Gᵢ = max(0, Rᵢ − Sᵢ) with Chart.js visual diagnostics.', 'student/skill-gap.php'],
        ['bi-map', 'Personalized Learning Roadmap', 'Prioritized task checklists persisted in MySQL so students always know what to learn next.', 'student/roadmap.php'],
        ['bi-folder2-open', 'Student Portfolio', 'Central showcase for academic projects, tech stacks, repositories, and certificates.', 'student/portfolio.php'],
        ['bi-briefcase-fill', 'Job & Internship Matching', 'Eligibility-first ranking formula J = 0.60S + 0.20E + 0.10L + 0.10P.', 'opportunities.php'],
        ['bi-building-check', 'Employer Dashboard', 'Verified companies post vacancies, inspect student portfolios, and update applicant statuses.', 'employer/dashboard.php'],
        ['bi-shield-lock', 'Application Tracking & Admin', 'Duplicate-application prevention, status notifications, and admin verification controls.', 'admin/dashboard.php'],
      ];
      foreach ($features as $f): ?>
      <div class="col-md-6 col-lg-3">
        <div class="setu-card p-4 h-100 d-flex flex-column">
          <div class="icon-box mb-3"><i class="bi <?= $f[0] ?>"></i></div>
          <h5 class="fw-bold text-navy fs-6"><?= $f[1] ?></h5>
          <p class="small text-secondary flex-grow-1"><?= $f[2] ?></p>
          <a href="<?= url($f[3]) ?>" class="small fw-semibold text-decoration-none text-navy">Open Module <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 4: HOW IT WORKS (6 STEPS) -->
<section class="section-pad bg-navy text-white">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge rounded-pill px-3 py-2 mb-2" style="background:rgba(214,173,85,0.18); color:var(--gold);">Student Journey</span>
      <h2 class="fw-bold">How SkillSetu Nepal Works</h2>
    </div>
    <div class="row g-4">
      <?php
      $steps = [
        ['Step 1 — Build Your Profile', 'Enter academic background, interests, location, and career preferences.'],
        ['Step 2 — Assess Your Skills', 'Complete structured technical and soft-skill assessments.'],
        ['Step 3 — Discover Your Career Fit', 'View ranked career recommendations and compatibility scores.'],
        ['Step 4 — Improve Your Skills', 'Identify missing skills and follow prioritized learning tasks.'],
        ['Step 5 — Showcase Your Work', 'Add projects, certificates, and practical evidence to your portfolio.'],
        ['Step 6 — Apply for Opportunities', 'Discover internships and entry-level jobs and track your applications.'],
      ];
      foreach ($steps as $i => $s): ?>
      <div class="col-md-6 col-lg-4">
        <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.12);">
          <div class="text-saffron fw-bold small mb-2">0<?= $i + 1 ?></div>
          <h5 class="fw-bold fs-6 text-white"><?= $s[0] ?></h5>
          <p class="small text-white-50 mb-0"><?= $s[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 5: CAREER EXPLORATION (DATABASE-DRIVEN) -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
      <div>
        <span class="section-kicker">Career Catalogue</span>
        <h2 class="fw-bold text-navy mb-0">Explore IT Career Paths in Nepal</h2>
      </div>
      <a href="<?= url('careers.php') ?>" class="btn btn-navy btn-sm px-3">View All Careers</a>
    </div>

    <div class="row g-4">
      <?php if (!empty($careersList)): ?>
        <?php foreach ($careersList as $c): ?>
        <div class="col-md-6 col-lg-4">
          <div class="setu-card p-4 h-100 d-flex flex-column">
            <h5 class="fw-bold text-navy"><?= e($c['title']) ?></h5>
            <p class="small text-secondary flex-grow-1"><?= e($c['description']) ?></p>
            <div class="mb-3">
              <small class="text-muted d-block mb-1 fw-semibold">Key Skills:</small>
              <div class="d-flex flex-wrap gap-1">
                <?php foreach (array_filter(explode(', ', (string)$c['req_skills'])) as $sk): ?>
                  <span class="badge bg-light text-dark border"><?= e($sk) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
            <a href="<?= url('careers.php?career=' . urlencode($c['slug'])) ?>" class="small fw-bold text-navy text-decoration-none">Career Details &rarr;</a>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12"><div class="alert alert-info">Import <code>database/skillsetu_nepal.sql</code> and <code>database/seed.sql</code> in phpMyAdmin to load the live 10-career MySQL catalogue.</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- SECTION 6 & 7: SKILL ASSESSMENT PREVIEW & ILLUSTRATIVE SKILL-GAP ANALYSIS -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <!-- Section 6: Skill Assessment Preview -->
      <div class="col-lg-6">
        <div class="setu-card p-4 h-100">
          <span class="section-kicker">Section 6 &bull; Illustrative Demo</span>
          <h3 class="fw-bold text-navy fs-4">Skill Assessment Categories</h3>
          <p class="small text-secondary">Actual proficiency scores are evaluated securely through the authenticated Student Dashboard.</p>
          <div class="d-flex flex-column gap-3 mt-3">
            <?php
            $cats = [
              ['Programming', 78], ['Web Development', 82], ['Database Management', 74],
              ['Computer Fundamentals', 70], ['Communication', 84], ['Problem Solving', 68]
            ];
            foreach ($cats as $cat): ?>
            <div>
              <div class="d-flex justify-content-between small fw-semibold mb-1">
                <span><?= $cat[0] ?></span><span><?= $cat[1] ?>% (Demo)</span>
              </div>
              <div class="progress" style="height:8px;">
                <div class="progress-bar" style="width:<?= $cat[1] ?>%; background:var(--royal);"></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Section 7: Skill-Gap Analysis Preview (Table 4.3 Illustrative Data) -->
      <div class="col-lg-6">
        <div class="setu-card p-4 h-100">
          <span class="section-kicker">Section 7 &bull; Illustrative Demo Data</span>
          <h3 class="fw-bold text-navy fs-4">Skill-Gap Analysis Preview</h3>
          <p class="small text-secondary">Formula: <code>Gᵢ = max(0, Rᵢ − Sᵢ)</code>. JavaScript shows the highest gap (30), so the roadmap prioritizes JavaScript first.</p>
          <div class="table-responsive mb-3">
            <table class="table table-sm table-bordered align-middle mb-0 text-center small">
              <thead class="table-light">
                <tr><th>Skill</th><th>Required (R)</th><th>Current (S)</th><th>Gap (G)</th></tr>
              </thead>
              <tbody>
                <tr><td class="fw-semibold">HTML</td><td>80</td><td>90</td><td class="text-success fw-bold">0</td></tr>
                <tr><td class="fw-semibold">CSS</td><td>80</td><td>75</td><td class="text-warning fw-bold">5</td></tr>
                <tr><td class="fw-semibold">JavaScript</td><td>80</td><td>50</td><td class="text-danger fw-bold">30</td></tr>
              </tbody>
            </table>
          </div>
          <div class="chart-box" style="height:200px;">
            <canvas id="homeGapChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 8: LEARNING ROADMAP PREVIEW -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-kicker">Illustrative Learning Roadmap</span>
      <h2 class="fw-bold text-navy">Prioritized Step-by-Step Preparation</h2>
    </div>
    <div class="row g-3">
      <?php
      $rmDemo = [
        ['Master Asynchronous JavaScript & DOM Events', 'High', 'Web Development', 'In Progress', 40],
        ['Build Responsive Bootstrap 5 & CSS Grid Layouts', 'Medium', 'Web Development', 'In Progress', 75],
        ['Publish Semantic HTML5 Portfolio Page', 'Low', 'Web Development', 'Completed', 100],
      ];
      foreach ($rmDemo as $rm): ?>
      <div class="col-md-4">
        <div class="setu-card p-4 h-100">
          <div class="d-flex justify-content-between mb-2">
            <span class="badge <?= $rm[1]==='High' ? 'bg-danger' : ($rm[1]==='Medium' ? 'bg-warning text-dark' : 'bg-success') ?>"><?= $rm[1] ?> Priority</span>
            <small class="text-muted"><?= $rm[2] ?></small>
          </div>
          <h6 class="fw-bold text-navy"><?= $rm[0] ?></h6>
          <div class="small text-secondary mb-2">Status: <strong><?= $rm[3] ?></strong></div>
          <div class="progress" style="height:7px;">
            <div class="progress-bar bg-success" style="width:<?= $rm[4] ?>%;"></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 9: LIVE JOB & INTERNSHIP OPPORTUNITIES -->
<section class="section-pad">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
      <div>
        <span class="section-kicker">Verified Listings</span>
        <h2 class="fw-bold text-navy mb-0">Job &amp; Internship Opportunities</h2>
      </div>
      <a href="<?= url('opportunities.php') ?>" class="btn btn-navy btn-sm px-3">Browse All Opportunities</a>
    </div>
    <div class="row g-4">
      <?php if (!empty($jobsList)): ?>
        <?php foreach ($jobsList as $j): ?>
        <div class="col-md-6 col-lg-4">
          <div class="setu-card p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
              <span class="badge bg-primary bg-opacity-10 text-primary"><?= e($j['opportunity_type']) ?></span>
              <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= e($j['location']) ?></small>
            </div>
            <h5 class="fw-bold text-navy mb-1"><?= e($j['title']) ?></h5>
            <p class="small text-muted mb-2"><?= e($j['company_name']) ?> &bull; <?= e($j['salary_range']) ?></p>
            <p class="small text-secondary flex-grow-1"><?= e(mb_strimwidth($j['description'], 0, 110, '...')) ?></p>
            <div class="small text-muted mb-3"><strong>Eligibility:</strong> <?= e($j['eligible_degrees']) ?></div>
            <a href="<?= url('opportunities.php?job=' . (int)$j['id']) ?>" class="btn btn-outline-dark btn-sm w-100">View Details &amp; Match Score</a>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12"><div class="alert alert-info">No approved listings in database yet. Import <code>database/seed.sql</code> to populate verified opportunities.</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- SECTION 10: PORTFOLIO SHOWCASE -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-5">
        <span class="section-kicker">Portfolio Showcase</span>
        <h2 class="fw-bold text-navy">Prove Your Skills With Real Projects</h2>
        <p class="text-secondary">Employers look beyond grades. SkillSetu Nepal lets students present projects, tech stacks, GitHub links, live demos, and certificates in one structured portfolio connected directly to their applications.</p>
        <a href="<?= url('student/portfolio.php') ?>" class="btn btn-navy px-4">Build Your Portfolio</a>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="setu-card p-4 h-100">
              <span class="badge bg-warning text-dark mb-2">Featured BCA Project</span>
              <h6 class="fw-bold text-navy">SkillSetu Nepal Platform</h6>
              <p class="small text-secondary">Three-tier PHP, PDO &amp; MySQL career intelligence system with deterministic matching engines.</p>
              <div class="small text-muted">HTML5 &bull; Bootstrap 5 &bull; PHP &bull; MySQL</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="setu-card p-4 h-100">
              <span class="badge bg-success mb-2">Verified Certificate</span>
              <h6 class="fw-bold text-navy">Web Engineering &amp; SQL Lab</h6>
              <p class="small text-secondary">Hands-on relational database normalization, RBAC authentication, and Chart.js reporting.</p>
              <div class="small text-muted">Ambition Guru College &bull; BCA V</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 11: CALL TO ACTION -->
<section class="section-pad">
  <div class="container">
    <div class="cta-banner p-5 text-center">
      <h2 class="fw-bold display-6 mb-3">Your Career Journey Starts Here.</h2>
      <p class="text-white-50 mx-auto mb-4" style="max-width:600px;">
        Take the next step toward building practical skills and discovering meaningful IT opportunities.
      </p>
      <div class="d-flex justify-content-center flex-wrap gap-3">
        <a href="<?= url('register.php') ?>" class="btn btn-saffron btn-lg px-4">Create Your Account</a>
        <a href="<?= url('careers.php') ?>" class="btn btn-outline-light btn-lg px-4">Explore Careers</a>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const ctx = document.getElementById('homeGapChart');
  if (ctx && window.Chart) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['HTML', 'CSS', 'JavaScript'],
        datasets: [
          { label: 'Required (R)', data: [80, 80, 80], backgroundColor: '#102B50', borderRadius: 6 },
          { label: 'Current (S)', data: [90, 75, 50], backgroundColor: '#F59E0B', borderRadius: 6 }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, max: 100 } }
      }
    });
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
