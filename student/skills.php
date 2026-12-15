<?php
$isDashboard = true;
$pageTitle = 'My Skills';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $skillsPost = $_POST['skills'] ?? [];
    $stmt = $pdo->prepare("
        INSERT INTO student_skills (student_id, skill_id, proficiency)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE proficiency = VALUES(proficiency)
    ");
    foreach ($skillsPost as $sid => $val) {
        $stmt->execute([$uid, (int)$sid, max(0, min(100, (int)$val))]);
    }
    set_flash('success', 'Skill proficiencies updated! Career recommendations and job match scores are recalculated.');
    redirect('student/skills.php');
}

$skillsMap = get_student_skills_map($pdo, $uid);
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-1">My Skill Proficiency Matrix</h3>
    <p class="small text-secondary mb-4">Rate each technical and soft skill from 0–100. Taking timed assessments also updates verified skill scores automatically.</p>
    <form method="post" class="setu-card p-4">
      <?= csrf_field() ?>
      <div class="row g-3">
        <?php foreach ($skillsMap as $sid => $sk): ?>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="fw-semibold text-navy small"><?= e($sk['name']) ?> <span class="badge bg-white text-secondary border ms-1"><?= e($sk['category']) ?></span></span>
              <span id="sk_out_<?= $sid ?>" class="fw-bold text-primary small"><?= (int)$sk['proficiency'] ?>%</span>
            </div>
            <input type="range" class="form-range skill-range-input" min="0" max="100" step="5" name="skills[<?= $sid ?>]" value="<?= (int)$sk['proficiency'] ?>" data-output-id="sk_out_<?= $sid ?>">
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-4">
        <button type="submit" class="btn btn-navy px-4">Save All Skill Levels</button>
      </div>
    </form>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
