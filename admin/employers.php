<?php
$isDashboard = true;
$pageTitle = 'Manage Employers';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
require_once __DIR__ . '/../includes/navbar.php';

$rows = $pdo->query("SELECT u.email, ep.* FROM employer_profiles ep JOIN users u ON u.id = ep.user_id ORDER BY ep.updated_at DESC")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">Employer Directory</h3>
    <div class="setu-card p-4">
      <div class="table-responsive">
        <table class="table small align-middle mb-0">
          <thead><tr><th>Company</th><th>Contact</th><th>Email</th><th>Location</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['company_name']) ?></td>
              <td><?= e($r['contact_person']) ?></td>
              <td><?= e($r['email']) ?></td>
              <td><?= e($r['location']) ?></td>
              <td><span class="badge <?= $r['verification_status']==='verified'?'bg-success':($r['verification_status']==='rejected'?'bg-danger':'bg-warning text-dark') ?>"><?= e(ucfirst($r['verification_status'])) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
