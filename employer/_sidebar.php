<?php $cur = basename($_SERVER['PHP_SELF'] ?? ''); ?>
<aside class="dash-sidebar">
  <div class="px-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
    <div class="small text-gold fw-bold text-uppercase">Employer Portal</div>
    <div class="fw-semibold text-white text-truncate"><?= e(current_user_name()) ?></div>
  </div>
  <nav class="nav flex-column">
    <a class="nav-link <?= $cur==='dashboard.php'?'active':'' ?>" href="<?= url('employer/dashboard.php') ?>"><i class="bi bi-speedometer2"></i>Overview</a>
    <a class="nav-link <?= $cur==='profile.php'?'active':'' ?>" href="<?= url('employer/profile.php') ?>"><i class="bi bi-building"></i>Company Profile</a>
    <a class="nav-link <?= $cur==='post-job.php'?'active':'' ?>" href="<?= url('employer/post-job.php') ?>"><i class="bi bi-plus-circle"></i>Post a Vacancy</a>
    <a class="nav-link <?= $cur==='manage-jobs.php'?'active':'' ?>" href="<?= url('employer/manage-jobs.php') ?>"><i class="bi bi-list-task"></i>Manage Vacancies</a>
    <a class="nav-link <?= $cur==='applicants.php'?'active':'' ?>" href="<?= url('employer/applicants.php') ?>"><i class="bi bi-people"></i>Applicants</a>
    <a class="nav-link text-danger mt-2" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-right"></i>Logout</a>
  </nav>
</aside>
