<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$isHeroPage = ($currentPage === 'index.php' && empty($isDashboard));
?>
<nav id="mainNavbar" class="navbar navbar-expand-lg fixed-top <?= $isHeroPage ? 'navbar-transparent' : 'navbar-scrolled' ?>">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
      <span class="brand-logo-wrap">
        <img src="<?= url('assets/images/logo/college-logo.png') ?>" alt="Ambition Guru College & SkillSetu Nepal Logo" width="38" height="38">
      </span>
      <span class="d-flex flex-column lh-1">
        <span class="fw-bold fs-5 text-white">Skill<span class="text-saffron">Setu</span> <span class="badge-nepal">NEPAL</span></span>
        <small class="brand-subtext"><?= e(APP_COLLEGE) ?> &bull; BCA V</small>
      </span>
    </a>

    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list fs-2"></i>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
        <li class="nav-item"><a class="nav-link <?= $currentPage==='index.php' ? 'active' : '' ?>" href="<?= url('index.php') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='about.php' ? 'active' : '' ?>" href="<?= url('about.php') ?>">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('index.php#features') ?>">Features</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='careers.php' ? 'active' : '' ?>" href="<?= url('careers.php') ?>">Explore Careers</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='opportunities.php' ? 'active' : '' ?>" href="<?= url('opportunities.php') ?>">Opportunities</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='contact.php' ? 'active' : '' ?>" href="<?= url('contact.php') ?>">Contact</a></li>
      </ul>

      <div class="d-flex align-items-center gap-2">
        <?php if (is_logged_in()):
          $dashUrl = match (current_user_role()) {
            'student'  => url('student/dashboard.php'),
            'employer' => url('employer/dashboard.php'),
            'admin'    => url('admin/dashboard.php'),
            default    => url('index.php'),
          };
        ?>
          <a href="<?= $dashUrl ?>" class="btn btn-gold btn-sm px-3 fw-semibold">
            <i class="bi bi-speedometer2 me-1"></i><?= e(ucfirst((string)current_user_role())) ?> Dashboard
          </a>
          <a href="<?= url('logout.php') ?>" class="btn btn-outline-light btn-sm px-3">Logout</a>
        <?php else: ?>
          <a href="<?= url('login.php') ?>" class="btn btn-outline-light btn-sm px-3">Login</a>
          <a href="<?= url('register.php') ?>" class="btn btn-saffron btn-sm px-3 fw-semibold">Get Started</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<?php if ($flash = get_flash()): ?>
<div class="container flash-wrap">
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm border-0" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
<?php endif; ?>
