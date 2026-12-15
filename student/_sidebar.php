<?php $cur = basename($_SERVER['PHP_SELF'] ?? ''); ?>
<aside class="dash-sidebar">
  <div class="px-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
    <div class="small text-gold fw-bold text-uppercase">Student Portal</div>
    <div class="fw-semibold text-white text-truncate"><?= e(current_user_name()) ?></div>
  </div>
  <nav class="nav flex-column">
    <a class="nav-link <?= $cur==='dashboard.php'?'active':'' ?>" href="<?= url('student/dashboard.php') ?>"><i class="bi bi-speedometer2"></i>Overview</a>
    <a class="nav-link <?= $cur==='profile.php'?'active':'' ?>" href="<?= url('student/profile.php') ?>"><i class="bi bi-person-badge"></i>My Profile</a>
    <a class="nav-link <?= $cur==='skills.php'?'active':'' ?>" href="<?= url('student/skills.php') ?>"><i class="bi bi-sliders"></i>My Skills</a>
    <a class="nav-link <?= $cur==='assessment.php'?'active':'' ?>" href="<?= url('student/assessment.php') ?>"><i class="bi bi-clipboard2-check"></i>Skill Assessment</a>
    <a class="nav-link <?= $cur==='results.php'?'active':'' ?>" href="<?= url('student/results.php') ?>"><i class="bi bi-award"></i>Attempt Results</a>
    <a class="nav-link <?= $cur==='career-recommendations.php'?'active':'' ?>" href="<?= url('student/career-recommendations.php') ?>"><i class="bi bi-compass"></i>Career Fit</a>
    <a class="nav-link <?= $cur==='skill-gap.php'?'active':'' ?>" href="<?= url('student/skill-gap.php') ?>"><i class="bi bi-bar-chart-steps"></i>Skill-Gap Analysis</a>
    <a class="nav-link <?= $cur==='roadmap.php'?'active':'' ?>" href="<?= url('student/roadmap.php') ?>"><i class="bi bi-signpost-split"></i>Learning Roadmap</a>
    <a class="nav-link <?= $cur==='portfolio.php'?'active':'' ?>" href="<?= url('student/portfolio.php') ?>"><i class="bi bi-folder2-open"></i>My Portfolio</a>
    <a class="nav-link <?= $cur==='jobs.php'?'active':'' ?>" href="<?= url('student/jobs.php') ?>"><i class="bi bi-briefcase"></i>Jobs &amp; Internships</a>
    <a class="nav-link <?= $cur==='applications.php'?'active':'' ?>" href="<?= url('student/applications.php') ?>"><i class="bi bi-send-check"></i>My Applications</a>
    <a class="nav-link text-danger mt-2" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-right"></i>Logout</a>
  </nav>
</aside>
