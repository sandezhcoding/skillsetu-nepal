<?php
$isDashboard = true;
$pageTitle = 'Learning Roadmap';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();

// Toggle completion persisted in MySQL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['toggle_item_id'])) {
    $iid = (int)$_POST['toggle_item_id'];
    $chk = $pdo->prepare("SELECT ri.id, ri.is_completed FROM roadmap_items ri JOIN roadmaps rm ON rm.id = ri.roadmap_id WHERE ri.id = ? AND rm.student_id = ?");
    $chk->execute([$iid, $uid]);
    if ($row = $chk->fetch()) {
        $newVal = $row['is_completed'] ? 0 : 1;
        $pdo->prepare("UPDATE roadmap_items SET is_completed = ?, completed_at = ? WHERE id = ?")
            ->execute([$newVal, $newVal ? date('Y-m-d H:i:s') : null, $iid]);
        set_flash('success', $newVal ? 'Learning milestone marked completed!' : 'Milestone reopened.');
    }
    redirect('student/roadmap.php');
}

// Generate roadmap for a selected career if requested or none exists
$genCid = isset($_GET['generate']) ? (int)$_GET['generate'] : 0;
if ($genCid > 0) {
    $recs = compute_career_recommendations($pdo, $uid);
    foreach ($recs as $r) {
        if ((int)$r['career']['id'] === $genCid) {
            $pdo->prepare("INSERT IGNORE INTO roadmaps (student_id, career_id) VALUES (?, ?)")->execute([$uid, $genCid]);
            $rmStmt = $pdo->prepare("SELECT id FROM roadmaps WHERE student_id = ? AND career_id = ?");
            $rmStmt->execute([$uid, $genCid]);
            $rmId = (int)$rmStmt->fetchColumn();
            $pdo->prepare("DELETE FROM roadmap_items WHERE roadmap_id = ?")->execute([$rmId]);
            $ins = $pdo->prepare("INSERT INTO roadmap_items (roadmap_id, skill_id, task_title, description, priority) VALUES (?, ?, ?, ?, ?)");
            foreach ($r['gaps'] as $g) {
                $prio = $g['gap'] >= 20 ? 'High' : ($g['gap'] > 0 ? 'Medium' : 'Low');
                $desc = $g['gap'] > 0
                    ? "Close your {$g['gap']}-point gap in {$g['name']} (Current: {$g['current']}%, Target: {$g['required']}%) through practical exercises."
                    : "Maintain your strong proficiency in {$g['name']} ({$g['current']}%) and showcase a project.";
                $ins->execute([$rmId, $g['skill_id'], "Master {$g['name']} for {$r['career']['title']}", $desc, $prio]);
            }
            set_flash('success', 'Personalized roadmap generated for ' . $r['career']['title'] . '!');
            redirect('student/roadmap.php');
        }
    }
}

$rmQuery = $pdo->prepare("SELECT rm.id, cp.title AS career_title FROM roadmaps rm JOIN career_paths cp ON cp.id = rm.career_id WHERE rm.student_id = ? ORDER BY rm.created_at DESC LIMIT 1");
$rmQuery->execute([$uid]);
$roadmap = $rmQuery->fetch();
$items = [];
if ($roadmap) {
    $itStmt = $pdo->prepare("SELECT ri.*, s.name AS skill_name FROM roadmap_items ri JOIN skills s ON s.id = ri.skill_id WHERE ri.roadmap_id = ? ORDER BY FIELD(ri.priority,'High','Medium','Low'), ri.id");
    $itStmt->execute([$roadmap['id']]);
    $items = $itStmt->fetchAll();
}
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold text-navy mb-0">Personalized Learning Roadmap</h3>
        <small class="text-secondary"><?= $roadmap ? 'Target Track: ' . e($roadmap['career_title']) : 'Generate a roadmap from Career Fit' ?></small>
      </div>
      <a href="<?= url('student/career-recommendations.php') ?>" class="btn btn-outline-dark btn-sm">Change Target Career</a>
    </div>

    <?php if (empty($items)): ?>
      <div class="setu-card p-5 text-center">
        <p class="text-secondary mb-3">You don't have an active roadmap yet. Pick a career path to auto-generate prioritized tasks.</p>
        <a href="<?= url('student/roadmap.php?generate=1') ?>" class="btn btn-saffron">Generate Frontend Developer Roadmap</a>
      </div>
    <?php else:
      $done = count(array_filter($items, fn($x) => !empty($x['is_completed'])));
      $pct = (int)round(($done / count($items)) * 100);
    ?>
      <div class="setu-card p-4 mb-4">
        <div class="d-flex justify-content-between small fw-bold mb-1"><span>Roadmap Progress</span><span><?= $done ?>/<?= count($items) ?> Completed (<?= $pct ?>%)</span></div>
        <div class="progress" style="height:10px;"><div class="progress-bar bg-success" style="width:<?= $pct ?>%;"></div></div>
      </div>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($items as $it): ?>
        <div class="setu-card p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="badge <?= $it['priority']==='High'?'bg-danger':($it['priority']==='Medium'?'bg-warning text-dark':'bg-success') ?>"><?= e($it['priority']) ?> Priority</span>
              <span class="badge bg-light text-dark border"><?= e($it['skill_name']) ?></span>
            </div>
            <h6 class="fw-bold mb-1 <?= $it['is_completed']?'text-decoration-line-through text-muted':'text-navy' ?>"><?= e($it['task_title']) ?></h6>
            <p class="small text-secondary mb-0"><?= e($it['description']) ?></p>
            <?php if ($it['completed_at']): ?><small class="text-success">Completed on <?= e($it['completed_at']) ?></small><?php endif; ?>
          </div>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="toggle_item_id" value="<?= (int)$it['id'] ?>">
            <button type="submit" class="btn btn-sm <?= $it['is_completed']?'btn-outline-secondary':'btn-success' ?>">
              <?= $it['is_completed'] ? 'Reopen' : 'Mark Complete' ?>
            </button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
