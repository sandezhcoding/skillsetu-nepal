<?php $cur = basename($_SERVER['PHP_SELF'] ?? ''); ?>
<aside class="dash-sidebar">
  <div class="px-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
    <div class="small text-gold fw-bold text-uppercase">Admin Panel</div>
    <div class="fw-semibold text-white text-truncate"><?= e(current_user_name()) ?></div>
  </div>
  <nav class="nav flex-column">
    <a class="nav-link <?= $cur==='dashboard.php'?'active':'' ?>" href="<?= url('admin/dashboard.php') ?>"><i class="bi bi-speedometer2"></i>Overview</a>
    <a class="nav-link <?= $cur==='students.php'?'active':'' ?>" href="<?= url('admin/students.php') ?>"><i class="bi bi-mortarboard"></i>Manage Students</a>
    <a class="nav-link <?= $cur==='employers.php'?'active':'' ?>" href="<?= url('admin/employers.php') ?>"><i class="bi bi-building"></i>Manage Employers</a>
    <a class="nav-link <?= $cur==='verify-employers.php'?'active':'' ?>" href="<?= url('admin/verify-employers.php') ?>"><i class="bi bi-patch-check"></i>Verify Employers</a>
    <a class="nav-link <?= $cur==='careers.php'?'active':'' ?>" href="<?= url('admin/careers.php') ?>"><i class="bi bi-compass"></i>Manage Careers</a>
    <a class="nav-link <?= $cur==='skills.php'?'active':'' ?>" href="<?= url('admin/skills.php') ?>"><i class="bi bi-sliders"></i>Manage Skills</a>
    <a class="nav-link <?= $cur==='assessments.php'?'active':'' ?>" href="<?= url('admin/assessments.php') ?>"><i class="bi bi-clipboard2-check"></i>Assessments</a>
    <a class="nav-link <?= $cur==='jobs.php'?'active':'' ?>" href="<?= url('admin/jobs.php') ?>"><i class="bi bi-briefcase"></i>Moderate Jobs</a>
    <a class="nav-link <?= $cur==='reports.php'?'active':'' ?>" href="<?= url('admin/reports.php') ?>"><i class="bi bi-bar-chart"></i>Platform Reports</a>
    <a class="nav-link text-danger mt-2" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-right"></i>Logout</a>
  </nav>
</aside>
