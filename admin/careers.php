<?php
$isDashboard = true;
$pageTitle = 'Manage Careers';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $title = trim($_POST['title'] ?? '');
    if ($title !== '') {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        $pdo->prepare("INSERT IGNORE INTO career_paths (slug, title, description, avg_entry_salary_npr) VALUES (?, ?, ?, ?)")
            ->execute([$slug, $title, trim($_POST['description'] ?? ''), trim($_POST['salary'] ?? 'NPR 30,000 - 55,000')]);
        set_flash('success', "Career '{$title}' added to catalogue.");
    }
    redirect('admin/careers.php');
}
$careers = $pdo->query("SELECT * FROM career_paths ORDER BY title")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Manage Career Catalogue</h3>
    <div class="setu-card p-4 mb-4">
      <form method="post" class="row g-2">
        <?= csrf_field() ?>
        <div class="col-md-3"><input type="text" name="title" required placeholder="Career Title" class="form-control form-control-sm"></div>
        <div class="col-md-3"><input type="text" name="salary" placeholder="NPR 35,000 - 60,000" class="form-control form-control-sm"></div>
        <div class="col-md-4"><input type="text" name="description" required placeholder="Short career overview" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-navy btn-sm w-100">Add Career</button></div>
      </form>
    </div>
    <div class="setu-card p-4">
      <table class="table small align-middle mb-0">
        <thead><tr><th>Career</th><th>Entry Salary (NPR)</th><th>Description</th></tr></thead>
        <tbody>
          <?php foreach ($careers as $c): ?>
          <tr><td class="fw-semibold"><?= e($c['title']) ?></td><td><?= e($c['avg_entry_salary_npr']) ?></td><td class="text-secondary"><?= e($c['description']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
