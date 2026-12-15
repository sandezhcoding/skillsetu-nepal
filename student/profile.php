<?php
$isDashboard = true;
$pageTitle = 'My Academic Profile';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $fullName = trim($_POST['full_name'] ?? '');
    if ($fullName !== '') {
        $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?")->execute([$fullName, $uid]);
        $_SESSION['user_name'] = $fullName;
    }
    $pdo->prepare("
        UPDATE student_profiles
        SET college = ?, degree = ?, semester = ?, location = ?, career_interests = ?, experience_score = ?, bio = ?, public_portfolio = ?
        WHERE user_id = ?
    ")->execute([
        trim($_POST['college'] ?? ''),
        trim($_POST['degree'] ?? 'BCA'),
        max(1, min(8, (int)($_POST['semester'] ?? 5))),
        trim($_POST['location'] ?? 'Kathmandu'),
        trim($_POST['career_interests'] ?? ''),
        max(0, min(100, (int)($_POST['experience_score'] ?? 40))),
        trim($_POST['bio'] ?? ''),
        isset($_POST['public_portfolio']) ? 1 : 0,
        $uid
    ]);
    set_flash('success', 'Academic profile updated successfully.');
    redirect('student/profile.php');
}

$stmt = $pdo->prepare("SELECT u.full_name, u.email, sp.* FROM users u JOIN student_profiles sp ON sp.user_id = u.id WHERE u.id = ?");
$stmt->execute([$uid]);
$p = $stmt->fetch();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">My Academic Profile</h3>
    <div class="setu-card p-4" style="max-width:760px;">
      <form method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="full_name" value="<?= e($p['full_name']) ?>" required class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Email (Read-Only)</label><input type="email" value="<?= e($p['email']) ?>" disabled class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">College / Institution</label><input type="text" name="college" value="<?= e($p['college']) ?>" required class="form-control"></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Programme</label>
          <select name="degree" class="form-select">
            <?php foreach (['BCA','BIT','BSc CSIT','BE Computer'] as $d): ?>
              <option value="<?= $d ?>" <?= $p['degree']===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Semester</label>
          <select name="semester" class="form-select">
            <?php for ($i=1;$i<=8;$i++): ?><option value="<?= $i ?>" <?= (int)$p['semester']===$i?'selected':'' ?>>Sem <?= $i ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Preferred Location</label><input type="text" name="location" value="<?= e($p['location']) ?>" required class="form-control"></div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Practical Experience Indicator (0-100)</label><input type="number" min="0" max="100" name="experience_score" value="<?= (int)$p['experience_score'] ?>" class="form-control"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Career Interests</label><input type="text" name="career_interests" value="<?= e($p['career_interests']) ?>" class="form-control"></div>
        <div class="col-12"><label class="form-label small fw-semibold">Short Bio</label><textarea name="bio" rows="3" class="form-control"><?= e($p['bio']) ?></textarea></div>
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="public_portfolio" id="pubPort" <?= !empty($p['public_portfolio']) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="pubPort">Allow verified employers to view my portfolio when I apply</label>
          </div>
        </div>
        <div class="col-12"><button type="submit" class="btn btn-navy px-4">Save Profile</button></div>
      </form>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
