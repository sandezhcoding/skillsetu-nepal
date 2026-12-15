<?php
$isDashboard = true;
$pageTitle = 'Manage Students';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

$rows = $pdo->query("SELECT u.id, u.full_name, u.email, u.created_at, sp.college, sp.degree, sp.semester FROM users u LEFT JOIN student_profiles sp ON sp.user_id = u.id WHERE u.role='student' ORDER BY u.created_at DESC")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Registered IT Students</h3>
    <div class="setu-card p-4">
      <div class="table-responsive">
        <table class="table small align-middle mb-0">
          <thead><tr><th>Name</th><th>Email</th><th>College</th><th>Programme</th><th>Joined</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['full_name']) ?></td>
              <td><?= e($r['email']) ?></td>
              <td><?= e($r['college']) ?></td>
              <td><?= e($r['degree']) ?> (Sem <?= (int)$r['semester'] ?>)</td>
              <td class="text-muted"><?= e($r['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
