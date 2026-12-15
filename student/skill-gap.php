<?php
$isDashboard = true;
$pageTitle = 'Skill-Gap Analysis';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();
$recs = compute_career_recommendations($pdo, $uid);
$selectedCid = isset($_GET['career']) ? (int)$_GET['career'] : ($recs[0]['career']['id'] ?? 1);
$active = $recs[0] ?? null;
foreach ($recs as $r) {
    if ((int)$r['career']['id'] === $selectedCid) { $active = $r; break; }
}
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
      <div>
        <h3 class="fw-bold text-navy mb-0">Skill-Gap Analysis</h3>
        <small class="text-secondary">Formula: <code>Gᵢ = max(0, Rᵢ &minus; Sᵢ)</code></small>
      </div>
      <form method="get" class="d-flex gap-2">
        <select name="career" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach ($recs as $r): ?>
            <option value="<?= (int)$r['career']['id'] ?>" <?= (int)$r['career']['id']===$selectedCid?'selected':'' ?>><?= e($r['career']['title']) ?> (<?= $r['score'] ?>%)</option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <?php if ($active): ?>
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="setu-card p-4">
          <h6 class="fw-bold text-navy mb-3">Gap Breakdown for <?= e($active['career']['title']) ?></h6>
          <div class="table-responsive">
            <table class="table align-middle small mb-0">
              <thead><tr><th>Skill</th><th>Required (R)</th><th>Current (S)</th><th>Gap (G)</th><th>Priority</th></tr></thead>
              <tbody>
                <?php foreach ($active['gaps'] as $g): ?>
                <tr>
                  <td class="fw-semibold"><?= e($g['name']) ?></td>
                  <td><?= $g['required'] ?></td>
                  <td><?= $g['current'] ?></td>
                  <td class="fw-bold <?= $g['gap']>0?'text-danger':'text-success' ?>"><?= $g['gap'] ?></td>
                  <td><span class="badge <?= $g['priority']==='High'?'bg-danger':($g['priority']==='Medium'?'bg-warning text-dark':'bg-success') ?>"><?= $g['priority'] ?></span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="setu-card p-4">
          <h6 class="fw-bold text-navy mb-3">Visual Deficit Chart</h6>
          <div class="chart-box">
            <canvas id="gapRadarChart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      const ctx = document.getElementById('gapRadarChart');
      if (ctx && window.Chart) {
        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: <?= json_encode(array_column($active['gaps'], 'name')) ?>,
            datasets: [
              { label: 'Required', data: <?= json_encode(array_column($active['gaps'], 'required')) ?>, backgroundColor: '#102B50', borderRadius: 6 },
              { label: 'Current', data: <?= json_encode(array_column($active['gaps'], 'current')) ?>, backgroundColor: '#F59E0B', borderRadius: 6 }
            ]
          },
          options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
        });
      }
    });
    </script>
    <?php endif; ?>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
