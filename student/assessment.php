<?php
$isDashboard = true;
$pageTitle = 'Skill Assessment';
require_once __DIR__ . '/../includes/header.php';
require_role('student');
require_once __DIR__ . '/../includes/navbar.php';

$uid = current_user_id();

// SERVER-SIDE GRADING (never trusts browser score or exposes correct answers!)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf() && isset($_POST['assessment_id'])) {
    $aid = (int)$_POST['assessment_id'];
    $answers = $_POST['ans'] ?? [];
    $qStmt = $pdo->prepare("SELECT id, skill_id, correct_option FROM assessment_questions WHERE assessment_id = ?");
    $qStmt->execute([$aid]);
    $questions = $qStmt->fetchAll();

    if (!empty($questions)) {
        $correct = 0;
        $skillStats = [];
        $pdo->beginTransaction();
        try {
            $attIns = $pdo->prepare("INSERT INTO assessment_attempts (student_id, assessment_id, score_percent, correct_count, total_questions) VALUES (?, ?, 0, 0, ?)");
            $attIns->execute([$uid, $aid, count($questions)]);
            $attemptId = (int)$pdo->lastInsertId();

            $ansIns = $pdo->prepare("INSERT INTO assessment_answers (attempt_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?)");
            foreach ($questions as $q) {
                $sel = strtoupper(trim((string)($answers[$q['id']] ?? '')));
                if (!in_array($sel, ['A','B','C','D'], true)) $sel = null;
                $ok = ($sel !== null && $sel === $q['correct_option']) ? 1 : 0;
                $correct += $ok;
                $ansIns->execute([$attemptId, $q['id'], $sel, $ok]);

                $sid = (int)$q['skill_id'];
                if (!isset($skillStats[$sid])) $skillStats[$sid] = ['ok' => 0, 'tot' => 0];
                $skillStats[$sid]['tot']++;
                $skillStats[$sid]['ok'] += $ok;
            }
            $scorePct = (int)round(($correct / count($questions)) * 100);
            $pdo->prepare("UPDATE assessment_attempts SET score_percent = ?, correct_count = ? WHERE id = ?")->execute([$scorePct, $correct, $attemptId]);

            // Update student's verified skill proficiency
            $upSk = $pdo->prepare("INSERT INTO student_skills (student_id, skill_id, proficiency, verified_via_assessment) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE proficiency = ROUND((proficiency * 0.4) + (VALUES(proficiency) * 0.6)), verified_via_assessment = 1");
            foreach ($skillStats as $sid => $st) {
                $pct = (int)round(($st['ok'] / $st['tot']) * 100);
                $upSk->execute([$uid, $sid, $pct]);
            }
            $pdo->commit();
            set_flash('success', "Assessment submitted! Server-verified score: {$scorePct}% ({$correct}/" . count($questions) . ").");
            redirect('student/results.php?attempt=' . $attemptId);
        } catch (Throwable $t) {
            $pdo->rollBack();
            error_log($t->getMessage());
            set_flash('danger', 'Unable to save assessment attempt.');
            redirect('student/assessment.php');
        }
    }
}

$activeId = isset($_GET['start']) ? (int)$_GET['start'] : 0;
$activeAssessment = null;
$activeQuestions = [];
if ($activeId > 0) {
    $st = $pdo->prepare("SELECT * FROM assessments WHERE id = ? AND is_active = 1");
    $st->execute([$activeId]);
    $activeAssessment = $st->fetch();
    if ($activeAssessment) {
        // Note: correct_option is intentionally NOT selected or sent to the browser!
        $qs = $pdo->prepare("SELECT id, question_text, option_a, option_b, option_c, option_d FROM assessment_questions WHERE assessment_id = ? ORDER BY id");
        $qs->execute([$activeId]);
        $activeQuestions = $qs->fetchAll();
    }
}
$allAssessments = $pdo->query("SELECT a.*, COUNT(aq.id) AS q_count FROM assessments a LEFT JOIN assessment_questions aq ON aq.assessment_id = a.id WHERE a.is_active = 1 GROUP BY a.id")->fetchAll();
?>
<div class="dash-wrapper">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <main class="dash-main">
    <?php if ($activeAssessment && !empty($activeQuestions)): ?>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h4 class="fw-bold text-navy mb-0"><?= e($activeAssessment['title']) ?></h4>
          <small class="text-secondary">One question at a time &bull; Server-validated scoring</small>
        </div>
        <div class="badge bg-warning text-dark fs-6 px-3 py-2 font-monospace" id="quizTimerBadge">05:00</div>
      </div>

      <form method="post" id="assessmentForm" class="setu-card p-4">
        <?= csrf_field() ?>
        <input type="hidden" name="assessment_id" value="<?= (int)$activeAssessment['id'] ?>">

        <?php foreach ($activeQuestions as $idx => $q): ?>
        <div class="quiz-step <?= $idx === 0 ? '' : 'd-none' ?>" data-step="<?= $idx ?>">
          <div class="small text-muted mb-2">Question <?= $idx + 1 ?> of <?= count($activeQuestions) ?></div>
          <h5 class="fw-bold text-navy mb-3"><?= e($q['question_text']) ?></h5>
          <?php foreach (['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'] as $letter => $col): ?>
          <label class="d-flex align-items-center gap-2 p-3 mb-2 rounded-3 border bg-light" style="cursor:pointer;">
            <input type="radio" name="ans[<?= (int)$q['id'] ?>]" value="<?= $letter ?>" class="form-check-input mt-0">
            <span><strong><?= $letter ?>.</strong> <?= e($q[$col]) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>

        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
          <button type="button" id="prevQBtn" class="btn btn-outline-secondary btn-sm" disabled>&larr; Previous</button>
          <div class="d-flex gap-2">
            <button type="button" id="nextQBtn" class="btn btn-navy btn-sm">Next &rarr;</button>
            <button type="submit" id="submitQBtn" class="btn btn-saffron btn-sm d-none">Submit Assessment</button>
          </div>
        </div>
      </form>

      <script>
      document.addEventListener('DOMContentLoaded', function () {
        const steps = document.querySelectorAll('.quiz-step');
        let idx = 0;
        const prevBtn = document.getElementById('prevQBtn');
        const nextBtn = document.getElementById('nextQBtn');
        const subBtn  = document.getElementById('submitQBtn');
        function renderStep() {
          steps.forEach((el, i) => el.classList.toggle('d-none', i !== idx));
          prevBtn.disabled = idx === 0;
          nextBtn.classList.toggle('d-none', idx === steps.length - 1);
          subBtn.classList.toggle('d-none', idx !== steps.length - 1);
        }
        prevBtn.addEventListener('click', () => { if (idx > 0) { idx--; renderStep(); } });
        nextBtn.addEventListener('click', () => { if (idx < steps.length - 1) { idx++; renderStep(); } });
        renderStep();

        let rem = <?= (int)$activeAssessment['duration_seconds'] ?>;
        const badge = document.getElementById('quizTimerBadge');
        const iv = setInterval(() => {
          rem--;
          const m = String(Math.floor(Math.max(0, rem) / 60)).padStart(2, '0');
          const s = String(Math.max(0, rem) % 60).padStart(2, '0');
          badge.textContent = m + ':' + s;
          if (rem <= 0) { clearInterval(iv); document.getElementById('assessmentForm').submit(); }
        }, 1000);
      });
      </script>
    <?php else: ?>
      <h3 class="fw-bold text-navy mb-1">Skill Assessments</h3>
      <p class="small text-secondary mb-4">Choose an assessment below to verify your technical proficiency on the server.</p>
      <div class="row g-4">
        <?php foreach ($allAssessments as $a): ?>
        <div class="col-md-6">
          <div class="setu-card p-4 h-100 d-flex flex-column">
            <span class="badge bg-primary bg-opacity-10 text-primary align-self-start mb-2"><?= e($a['category']) ?></span>
            <h5 class="fw-bold text-navy"><?= e($a['title']) ?></h5>
            <p class="small text-secondary flex-grow-1"><?= e($a['description']) ?></p>
            <div class="small text-muted mb-3"><i class="bi bi-question-circle me-1"></i><?= (int)$a['q_count'] ?> Questions &bull; <i class="bi bi-clock me-1"></i><?= (int)round($a['duration_seconds']/60) ?> Mins</div>
            <a href="<?= url('student/assessment.php?start=' . (int)$a['id']) ?>" class="btn btn-navy btn-sm">Start Timed Assessment</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
