<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $sent = true;
}
?>
<section class="inner-hero">
  <div class="container">
    <h1 class="fw-bold">Contact SkillSetu Nepal</h1>
    <p class="text-white-50 mb-0">Reach out to the project team at <?= e(APP_COLLEGE) ?>.</p>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="setu-card p-4 h-100">
          <h5 class="fw-bold text-navy mb-3">Project Contact Details</h5>
          <p class="small text-secondary">Update these values anytime inside <code>config/app.php</code>.</p>
          <ul class="list-unstyled small">
            <li class="mb-2"><i class="bi bi-building text-saffron me-2"></i><?= e(CONTACT_ADDRESS) ?></li>
            <li class="mb-2"><i class="bi bi-envelope text-saffron me-2"></i><?= e(CONTACT_EMAIL) ?></li>
            <li class="mb-2"><i class="bi bi-telephone text-saffron me-2"></i><?= e(CONTACT_PHONE) ?></li>
            <li><i class="bi bi-people text-saffron me-2"></i><?= e(APP_TEAM) ?></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="setu-card p-4">
          <h5 class="fw-bold text-navy mb-3">Send a Message</h5>
          <?php if ($sent): ?>
            <div class="alert alert-success">Thank you! Your inquiry has been received cleanly.</div>
          <?php endif; ?>
          <form method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="name" required class="form-control"></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" required class="form-control"></div>
              <div class="col-12"><label class="form-label small fw-semibold">Message</label><textarea name="message" rows="4" required class="form-control"></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-navy px-4">Send Message</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
