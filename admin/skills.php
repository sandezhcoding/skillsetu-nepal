<?php
$isDashboard = true;
$pageTitle = 'Manage Skills';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $pdo->prepare("INSERT IGNORE INTO skills (name, category) VALUES (?, ?)")->execute([$name, $_POST['category'] ?? 'Programming']);
        set_flash('success', "Skill '{$name}' added.");
    }
    redirect('admin/skills.php');
}
$skills = $pdo->query("SELECT * FROM skills ORDER BY category, name")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Manage Skill Catalogue</h3>
    <div class="setu-card p-4 mb-4" style="max-width:650px;">
      <form method="post" class="row g-2">
        <?= csrf_field() ?>
        <div class="col-md-5"><input type="text" name="name" required placeholder="Skill name (e.g. Laravel)" class="form-control form-control-sm"></div>
        <div class="col-md-4">
          <select name="category" class="form-select form-select-sm">
            <?php foreach (['Programming','Web Development','Database Management','Computer Fundamentals','Communication','Problem Solving'] as $cat): ?>
              <option><?= $cat ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3"><button type="submit" class="btn btn-navy btn-sm w-100">Add Skill</button></div>
      </form>
    </div>
    <div class="setu-card p-4 d-flex flex-wrap gap-2">
      <?php foreach ($skills as $s): ?>
        <span class="badge bg-light text-dark border p-2"><?= e($s['name']) ?> <small class="text-muted">(<?= e($s['category']) ?>)</small></span>
      <?php endforeach; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
