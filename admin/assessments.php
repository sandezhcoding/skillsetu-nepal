<?php
$isDashboard = true;
$pageTitle = 'Manage Assessments';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['question_text'])) {
    $pdo->prepare("INSERT INTO assessment_questions (assessment_id, skill_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute([
            (int)$_POST['assessment_id'], (int)$_POST['skill_id'],
            trim($_POST['question_text']), trim($_POST['option_a']), trim($_POST['option_b']),
            trim($_POST['option_c']), trim($_POST['option_d']), $_POST['correct_option']
        ]);
    set_flash('success', 'New assessment question added to question bank.');
    redirect('admin/assessments.php');
}

$assessments = $pdo->query("SELECT * FROM assessments")->fetchAll();
$skills = $pdo->query("SELECT * FROM skills ORDER BY name")->fetchAll();
$qCount = (int)$pdo->query("SELECT COUNT(*) FROM assessment_questions")->fetchColumn();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Assessments &amp; Question Bank (<?= $qCount ?> Questions)</h3>
    <div class="setu-card p-4">
      <h6 class="fw-bold text-navy mb-3">Add Multiple-Choice Question</h6>
      <form method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6"><label class="form-label small fw-semibold">Assessment</label>
          <select name="assessment_id" class="form-select"><?php foreach ($assessments as $a): ?><option value="<?= (int)$a['id'] ?>"><?= e($a['title']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-6"><label class="form-label small fw-semibold">Target Skill</label>
          <select name="skill_id" class="form-select"><?php foreach ($skills as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-12"><label class="form-label small fw-semibold">Question Text</label><input type="text" name="question_text" required class="form-control"></div>
        <div class="col-md-6"><input type="text" name="option_a" required placeholder="Option A" class="form-control"></div>
        <div class="col-md-6"><input type="text" name="option_b" required placeholder="Option B" class="form-control"></div>
        <div class="col-md-6"><input type="text" name="option_c" required placeholder="Option C" class="form-control"></div>
        <div class="col-md-6"><input type="text" name="option_d" required placeholder="Option D" class="form-control"></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Correct Option</label>
          <select name="correct_option" class="form-select"><option>A</option><option>B</option><option>C</option><option>D</option></select>
        </div>
        <div class="col-12"><button type="submit" class="btn btn-navy">Save Question</button></div>
      </form>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
