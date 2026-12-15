<?php
$pageTitle = 'Explore IT Careers';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$careers = [];
$selectedSlug = $_GET['career'] ?? '';
if ($pdo instanceof PDO) {
    $careers = $pdo->query("SELECT * FROM career_paths ORDER BY title")->fetchAll();
}
?>
<section class="inner-hero">
  <div class="container">
    <h1 class="fw-bold">Explore IT Career Paths</h1>
    <p class="text-white-50 mb-0">Inspect required skills, importance weights, and typical entry paths stored in our MySQL career catalogue.</p>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($careers as $c):
        $csStmt = $pdo->prepare("SELECT s.name, cs.required_proficiency, cs.weight FROM career_skills cs JOIN skills s ON s.id = cs.skill_id WHERE cs.career_id = ? ORDER BY cs.weight DESC");
        $csStmt->execute([$c['id']]);
        $reqs = $csStmt->fetchAll();
        $highlight = ($selectedSlug !== '' && $selectedSlug === $c['slug']);
      ?>
      <div class="col-md-6">
        <div class="setu-card p-4 h-100 <?= $highlight ? 'border-warning border-2' : '' ?>">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h4 class="fw-bold text-navy mb-0"><?= e($c['title']) ?></h4>
            <span class="badge bg-light text-dark border"><?= e($c['avg_entry_salary_npr']) ?></span>
          </div>
          <p class="small text-secondary"><?= e($c['description']) ?></p>
          <table class="table table-sm small mb-3">
            <thead><tr><th>Required Skill</th><th class="text-center">Target</th><th class="text-center">Weight</th></tr></thead>
            <tbody>
              <?php foreach ($reqs as $r): ?>
              <tr>
                <td><?= e($r['name']) ?></td>
                <td class="text-center"><?= (int)$r['required_proficiency'] ?>%</td>
                <td class="text-center"><?= (int)round($r['weight'] * 100) ?>%</td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a href="<?= url('student/career-recommendations.php') ?>" class="btn btn-navy btn-sm">Check My Compatibility Score</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
