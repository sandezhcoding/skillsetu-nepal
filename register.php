<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) redirect(current_user_role() . '/dashboard.php');

$roleTab = ($_GET['role'] ?? $_POST['role'] ?? 'student') === 'employer' ? 'employer' : 'student';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token. Please try again.';
    } elseif (!($pdo instanceof PDO)) {
        $error = $db_error ?? 'Database unavailable.';
    } else {
        $role = ($_POST['role'] ?? 'student') === 'employer' ? 'employer' : 'student';
        $email = trim(strtolower($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? ($_POST['company_name'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($fullName === '') {
            $error = 'Please enter your name or company name.';
        } else {
            // TC-01 Duplicate email rejection
            $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $chk->execute([$email]);
            if ($chk->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $pdo->beginTransaction();
                try {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $ins = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
                    $ins->execute([$fullName, $email, $hash, $role]);
                    $uid = (int)$pdo->lastInsertId();

                    if ($role === 'student') {
                        $sp = $pdo->prepare("INSERT INTO student_profiles (user_id, college, degree, semester, location, career_interests) VALUES (?, ?, ?, ?, ?, ?)");
                        $sp->execute([
                            $uid,
                            trim($_POST['college'] ?? 'Ambition Guru College'),
                            trim($_POST['degree'] ?? 'BCA'),
                            max(1, min(8, (int)($_POST['semester'] ?? 5))),
                            trim($_POST['location'] ?? 'Kathmandu'),
                            trim($_POST['career_interests'] ?? '')
                        ]);
                    } else {
                        $website = trim($_POST['website'] ?? '');
                        if (!is_valid_url($website)) $website = '';
                        $ep = $pdo->prepare("INSERT INTO employer_profiles (user_id, company_name, contact_person, description, website, location, verification_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
                        $ep->execute([
                            $uid,
                            trim($_POST['company_name'] ?? $fullName),
                            trim($_POST['contact_person'] ?? $fullName),
                            trim($_POST['description'] ?? ''),
                            $website,
                            trim($_POST['location'] ?? 'Kathmandu')
                        ]);
                    }
                    $pdo->commit();
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $uid;
                    $_SESSION['user_name'] = $fullName;
                    $_SESSION['user_role'] = $role;
                    set_flash('success', $role === 'employer'
                        ? 'Employer account created! Your profile is pending administrator verification.'
                        : 'Student account created! Welcome to SkillSetu Nepal.');
                    redirect($role . '/dashboard.php');
                } catch (Throwable $t) {
                    $pdo->rollBack();
                    error_log($t->getMessage());
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Create Account';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="section-pad" style="padding-top:6.8rem;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="setu-card p-4 p-md-5">
          <h3 class="fw-bold text-navy text-center mb-1">Create Your SkillSetu Account</h3>
          <p class="small text-secondary text-center mb-4">Choose Student or Employer registration below</p>

          <ul class="nav nav-pills nav-fill mb-4">
            <li class="nav-item"><a class="nav-link <?= $roleTab==='student' ? 'active bg-navy' : 'text-navy bg-light' ?>" href="<?= url('register.php?role=student') ?>">IT Student</a></li>
            <li class="nav-item"><a class="nav-link <?= $roleTab==='employer' ? 'active bg-navy' : 'text-navy bg-light' ?>" href="<?= url('register.php?role=employer') ?>">Employer</a></li>
          </ul>

          <?php if ($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>

          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="role" value="<?= e($roleTab) ?>">

            <?php if ($roleTab === 'student'): ?>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="full_name" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">College / Institution</label><input type="text" name="college" value="Ambition Guru College" required class="form-control"></div>
                <div class="col-md-3">
                  <label class="form-label small fw-semibold">Programme</label>
                  <select name="degree" class="form-select"><option>BCA</option><option>BIT</option><option>BSc CSIT</option><option>BE Computer</option></select>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-semibold">Semester</label>
                  <select name="semester" class="form-select"><?php for ($i=1;$i<=8;$i++): ?><option value="<?= $i ?>" <?= $i===5?'selected':'' ?>>Sem <?= $i ?></option><?php endfor; ?></select>
                </div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" value="Kathmandu" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Career Interests</label><input type="text" name="career_interests" placeholder="e.g. Frontend, PHP, Cybersecurity" class="form-control"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Password (min 6 characters)</label><input type="password" name="password" minlength="6" required class="form-control"></div>
              </div>
            <?php else: ?>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label small fw-semibold">Company Name</label><input type="text" name="company_name" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Contact Person</label><input type="text" name="contact_person" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Business Email</label><input type="email" name="email" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" value="Kathmandu" required class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Website (optional)</label><input type="url" name="website" placeholder="https://company.com" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Password (min 6 characters)</label><input type="password" name="password" minlength="6" required class="form-control"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Company Description</label><textarea name="description" rows="3" required class="form-control"></textarea></div>
              </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-saffron w-100 py-2 mt-4">Create <?= ucfirst($roleTab) ?> Account</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
