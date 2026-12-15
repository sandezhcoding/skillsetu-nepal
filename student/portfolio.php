<?php
$isDashboard = true;
$pageTitle = 'My Portfolio';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    if (isset($_POST['delete_id'])) {
        $pdo->prepare("DELETE FROM student_projects WHERE id = ? AND student_id = ?")->execute([(int)$_POST['delete_id'], $uid]);
        set_flash('info', 'Project removed from portfolio.');
        redirect('student/portfolio.php');
    } else {
        $repo = trim($_POST['repo_url'] ?? '');
        $live = trim($_POST['live_url'] ?? '');
        if (!is_valid_url($repo) || !is_valid_url($live)) {
            set_flash('danger', 'Please provide valid http:// or https:// URLs.');
            redirect('student/portfolio.php');
        }
        $imgUpload = validate_uploaded_image($_FILES['project_image'] ?? [], 'projects');
        if (!$imgUpload['ok']) {
            set_flash('danger', $imgUpload['error']);
            redirect('student/portfolio.php');
        }
        $pdo->prepare("INSERT INTO student_projects (student_id, title, description, tech_stack, image_path, repo_url, live_url, certificate_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                $uid,
                trim($_POST['title'] ?? ''),
                trim($_POST['description'] ?? ''),
                trim($_POST['tech_stack'] ?? ''),
                $imgUpload['path'],
                $repo,
                $live,
                trim($_POST['certificate_details'] ?? '')
            ]);
        set_flash('success', 'Project added to your portfolio!');
        redirect('student/portfolio.php');
    }
}

$pStmt = $pdo->prepare("SELECT * FROM student_projects WHERE student_id = ? ORDER BY created_at DESC");
$pStmt->execute([$uid]);
$projects = $pStmt->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <h3 class="fw-bold text-navy mb-4">My Student Portfolio</h3>
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="setu-card p-4">
          <h6 class="fw-bold text-navy mb-3">Add Project or Certificate</h6>
          <form method="post" enctype="multipart/form-data" class="d-flex flex-column gap-3">
            <?= csrf_field() ?>
            <div><label class="form-label small fw-semibold">Project Title</label><input type="text" name="title" required class="form-control"></div>
            <div><label class="form-label small fw-semibold">Technology Stack</label><input type="text" name="tech_stack" required placeholder="HTML5, Bootstrap 5, PHP, MySQL" class="form-control"></div>
            <div><label class="form-label small fw-semibold">Description</label><textarea name="description" rows="3" required class="form-control"></textarea></div>
            <div><label class="form-label small fw-semibold">Repository URL</label><input type="url" name="repo_url" placeholder="https://github.com/..." class="form-control"></div>
            <div><label class="form-label small fw-semibold">Live Demo URL (Optional)</label><input type="url" name="live_url" placeholder="https://..." class="form-control"></div>
            <div><label class="form-label small fw-semibold">Certificate Details (Optional)</label><input type="text" name="certificate_details" placeholder="Course / Award name" class="form-control"></div>
            <div><label class="form-label small fw-semibold">Project Thumbnail (JPG/PNG, max 2MB)</label><input type="file" name="project_image" accept="image/png,image/jpeg,image/webp" class="form-control"></div>
            <button type="submit" class="btn btn-navy">Add to Portfolio</button>
          </form>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="row g-3">
          <?php if (empty($projects)): ?>
            <div class="col-12"><div class="setu-card p-4 text-center text-secondary">No projects added yet.</div></div>
          <?php else: foreach ($projects as $pr): ?>
          <div class="col-md-6">
            <div class="setu-card p-4 h-100 d-flex flex-column">
              <?php if (!empty($pr['image_path'])): ?>
                <img src="<?= url($pr['image_path']) ?>" alt="<?= e($pr['title']) ?>" class="img-fluid rounded-3 mb-3" style="max-height:150px; object-fit:cover;">
              <?php endif; ?>
              <h6 class="fw-bold text-navy"><?= e($pr['title']) ?></h6>
              <p class="small text-secondary flex-grow-1"><?= e($pr['description']) ?></p>
              <div class="small text-primary mb-2"><?= e($pr['tech_stack']) ?></div>
              <?php if ($pr['certificate_details']): ?><div class="small text-success mb-2"><i class="bi bi-patch-check me-1"></i><?= e($pr['certificate_details']) ?></div><?php endif; ?>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <div class="d-flex gap-2 small">
                  <?php if ($pr['repo_url']): ?><a href="<?= e($pr['repo_url']) ?>" target="_blank" rel="noopener">Repo</a><?php endif; ?>
                  <?php if ($pr['live_url']): ?><a href="<?= e($pr['live_url']) ?>" target="_blank" rel="noopener">Live</a><?php endif; ?>
                </div>
                <form method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="delete_id" value="<?= (int)$pr['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Delete</button>
                </form>
              </div>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
