<?php if (empty($isDashboard)): ?>
<footer class="site-footer pt-5 pb-4 mt-auto">
  <div class="container">
    <div class="row g-4 pb-4 border-bottom border-white border-opacity-10">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="brand-logo-wrap">
            <img src="<?= url('assets/images/logo/college-logo.png') ?>" alt="Ambition Guru College Logo" width="40" height="40">
          </span>
          <div>
            <div class="fw-bold fs-5 text-white">Skill<span class="text-saffron">Setu</span> Nepal</div>
            <small class="text-white-50"><?= e(APP_COLLEGE) ?> (<?= e(APP_UNIVERSITY) ?>)</small>
          </div>
        </div>
        <p class="small text-white-50 mb-3"><?= e(APP_TAGLINE) ?> Connecting academic IT learning in Nepal to structured career readiness and verified internships.</p>
        <p class="small text-gold mb-0"><i class="bi bi-people-fill me-1"></i>Team: <?= e(APP_TEAM) ?></p>
      </div>

      <div class="col-6 col-lg-2">
        <h6 class="text-white fw-bold mb-3">Navigation</h6>
        <ul class="list-unstyled small footer-links">
          <li><a href="<?= url('index.php') ?>">Home</a></li>
          <li><a href="<?= url('about.php') ?>">About &amp; Setu Vision</a></li>
          <li><a href="<?= url('careers.php') ?>">Explore Careers</a></li>
          <li><a href="<?= url('opportunities.php') ?>">Opportunities</a></li>
          <li><a href="<?= url('contact.php') ?>">Contact</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h6 class="text-white fw-bold mb-3">Student &amp; Employer</h6>
        <ul class="list-unstyled small footer-links">
          <li><a href="<?= url('register.php?role=student') ?>">Student Registration</a></li>
          <li><a href="<?= url('student/assessment.php') ?>">Skill Assessments</a></li>
          <li><a href="<?= url('student/roadmap.php') ?>">Learning Roadmaps</a></li>
          <li><a href="<?= url('register.php?role=employer') ?>">Employer Registration</a></li>
          <li><a href="<?= url('login.php') ?>">Portal Login</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h6 class="text-white fw-bold mb-3">Contact (Editable Config)</h6>
        <ul class="list-unstyled small text-white-50 mb-3">
          <li class="mb-2"><i class="bi bi-geo-alt text-saffron me-2"></i><?= e(CONTACT_ADDRESS) ?></li>
          <li class="mb-2"><i class="bi bi-envelope text-saffron me-2"></i><?= e(CONTACT_EMAIL) ?></li>
          <li><i class="bi bi-telephone text-saffron me-2"></i><?= e(CONTACT_PHONE) ?></li>
        </ul>
        <div class="d-flex gap-2">
          <a href="<?= e(SOCIAL_GITHUB) ?>" class="social-icon" aria-label="GitHub"><i class="bi bi-github"></i></a>
          <a href="<?= e(SOCIAL_LINKEDIN) ?>" class="social-icon" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="<?= e(SOCIAL_FACEBOOK) ?>" class="social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
        </div>
      </div>
    </div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-white-50">
      <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &mdash; <?= e(APP_PROGRAM) ?>.</span>
      <span>Deterministic PHP &amp; MySQL Career Intelligence Platform</span>
    </div>
  </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/main.js') ?>"></script>
<script src="<?= url('assets/js/animations.js') ?>"></script>
<?php if (!empty($isDashboard)): ?>
<script src="<?= url('assets/js/dashboard.js') ?>"></script>
<?php endif; ?>
</body>
</html>
