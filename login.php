<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) {
    redirect(current_user_role() . '/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif (!($pdo instanceof PDO)) {
        $error = $db_error ?? 'Database unavailable.';
    } else {
        $email = trim(strtolower($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect($user['role'] . '/dashboard.php');
        } else {
            $error = 'Invalid email address or password.';
        }
    }
}

$pageTitle = 'Sign In';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="section-pad" style="padding-top:7rem;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="setu-card p-4 p-md-5">
          <div class="text-center mb-4">
            <div class="brand-logo-wrap mb-2"><img src="<?= url('assets/images/logo/college-logo.png') ?>" alt="Logo" width="44" height="44"></div>
            <h3 class="fw-bold text-navy mb-1">Sign In to SkillSetu Nepal</h3>
            <p class="small text-secondary">Role-based access for Students, Employers &amp; Admins</p>
          </div>
          <?php if ($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
          <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Email Address</label>
              <input type="email" name="email" required class="form-control" placeholder="name@example.com">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" name="password" required class="form-control" placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-navy w-100 py-2">Sign In</button>
          </form>
          <div class="text-center mt-3 small">
            New to SkillSetu Nepal? <a href="<?= url('register.php') ?>" class="fw-bold text-navy">Create an Account</a>
          </div>
          <hr>
          <div class="small text-muted">
            <strong>Seeded Demo Accounts:</strong><br>
            Student: <code>sandesh@ambitionguru.edu.np</code> / <code>password</code><br>
            Employer: <code>hr@nepaltechworks.com</code> / <code>password</code><br>
            Admin: <code>admin@skillsetunepal.edu.np</code> / <code>password</code>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
