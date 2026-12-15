<?php
// Output escaping against XSS
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string {
    $base = defined('BASE_URL') ? BASE_URL : '';
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function is_valid_url(?string $url): bool {
    if ($url === null || trim($url) === '') return true;
    $filtered = filter_var(trim($url), FILTER_VALIDATE_URL);
    if (!$filtered) return false;
    $scheme = parse_url($filtered, PHP_URL_SCHEME);
    return in_array(strtolower((string)$scheme), ['http', 'https'], true);
}

// =====================================================================
// DETERMINISTIC EXPLAINABLE SCORING ENGINES (CHAPTER 4.5)
// =====================================================================

/**
 * Fetch student skills keyed by skill_id => ['name'=>..., 'proficiency'=>...]
 */
function get_student_skills_map(PDO $pdo, int $studentId): array {
    $stmt = $pdo->prepare("
        SELECT s.id, s.name, s.category, COALESCE(ss.proficiency, 0) AS proficiency
        FROM skills s
        LEFT JOIN student_skills ss ON ss.skill_id = s.id AND ss.student_id = ?
        ORDER BY s.category, s.name
    ");
    $stmt->execute([$studentId]);
    $map = [];
    foreach ($stmt->fetchAll() as $row) {
        $map[(int)$row['id']] = $row;
    }
    return $map;
}

/**
 * Career Compatibility Formula: C = Sum(wi * si) / Sum(wi)
 */
function compute_career_recommendations(PDO $pdo, int $studentId): array {
    $skillsMap = get_student_skills_map($pdo, $studentId);
    $careers = $pdo->query("SELECT * FROM career_paths ORDER BY title")->fetchAll();
    $csStmt = $pdo->prepare("
        SELECT cs.skill_id, cs.required_proficiency, cs.weight, s.name, s.category
        FROM career_skills cs
        JOIN skills s ON s.id = cs.skill_id
        WHERE cs.career_id = ?
    ");

    $results = [];
    foreach ($careers as $career) {
        $csStmt->execute([$career['id']]);
        $reqs = $csStmt->fetchAll();
        $weightedSum = 0.0;
        $totalWeight = 0.0;
        $matching = [];
        $missing = [];
        $gaps = [];

        foreach ($reqs as $r) {
            $sid = (int)$r['skill_id'];
            $curr = isset($skillsMap[$sid]) ? (int)$skillsMap[$sid]['proficiency'] : 0;
            $req = (int)$r['required_proficiency'];
            $w = (float)$r['weight'];
            $gap = max(0, $req - $curr);

            $weightedSum += ($w * $curr);
            $totalWeight += $w;

            $item = [
                'skill_id' => $sid,
                'name' => $r['name'],
                'category' => $r['category'],
                'required' => $req,
                'current' => $curr,
                'weight' => $w,
                'gap' => $gap,
                'priority' => $gap >= 20 ? 'High' : ($gap > 0 ? 'Medium' : 'Ready')
            ];
            $gaps[] = $item;
            if ($gap === 0) {
                $matching[] = $r['name'];
            } else {
                $missing[] = $r['name'] . " (-{$gap})";
            }
        }

        $score = $totalWeight > 0 ? (int)round($weightedSum / $totalWeight) : 0;
        usort($gaps, fn($a, $b) => $b['gap'] <=> $a['gap']);

        $results[] = [
            'career' => $career,
            'score' => $score,
            'matching' => $matching,
            'missing' => $missing,
            'gaps' => $gaps
        ];
    }

    usort($results, fn($a, $b) => $b['score'] <=> $a['score']);
    return $results;
}

/**
 * Readiness Indicator Formula: R = 0.50S + 0.25P + 0.15E + 0.10X
 */
function compute_readiness_indicator(PDO $pdo, int $studentId): array {
    $stmt = $pdo->prepare("SELECT AVG(proficiency) FROM student_skills WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $S = (float)($stmt->fetchColumn() ?: 0);

    $pStmt = $pdo->prepare("SELECT COUNT(*) FROM student_projects WHERE student_id = ?");
    $pStmt->execute([$studentId]);
    $projCount = (int)$pStmt->fetchColumn();
    $P = min(100.0, $projCount > 0 ? (25.0 + $projCount * 25.0) : 0.0);

    $profStmt = $pdo->prepare("SELECT semester, experience_score FROM student_profiles WHERE user_id = ?");
    $profStmt->execute([$studentId]);
    $prof = $profStmt->fetch();
    $sem = $prof ? (int)$prof['semester'] : 1;
    $E = min(100.0, 40.0 + ($sem * 7.5));
    $X = $prof ? min(100.0, (float)$prof['experience_score']) : 0.0;

    $R = (int)round(0.50 * $S + 0.25 * $P + 0.15 * $E + 0.10 * $X);
    return [
        'R' => $R,
        'S' => (int)round($S),
        'P' => (int)round($P),
        'E' => (int)round($E),
        'X' => (int)round($X),
        'projects' => $projCount
    ];
}

/**
 * Job Matching Formula: J = 0.60S + 0.20E + 0.10L + 0.10P
 */
function compute_job_match(PDO $pdo, int $studentId, array $job): array {
    $skillsMap = get_student_skills_map($pdo, $studentId);
    $profStmt = $pdo->prepare("SELECT degree, location FROM student_profiles WHERE user_id = ?");
    $profStmt->execute([$studentId]);
    $profile = $profStmt->fetch() ?: ['degree' => 'BCA', 'location' => 'Kathmandu'];

    $jsStmt = $pdo->prepare("
        SELECT js.skill_id, js.min_proficiency, s.name
        FROM job_skills js
        JOIN skills s ON s.id = js.skill_id
        WHERE js.job_id = ?
    ");
    $jsStmt->execute([$job['id']]);
    $reqSkills = $jsStmt->fetchAll();

    // S: Skill compatibility
    $skillRatioSum = 0.0;
    foreach ($reqSkills as $rs) {
        $curr = isset($skillsMap[(int)$rs['skill_id']]) ? (int)$skillsMap[(int)$rs['skill_id']]['proficiency'] : 0;
        $minP = max(1, (int)$rs['min_proficiency']);
        $skillRatioSum += min(1.0, $curr / $minP) * 100.0;
    }
    $S = count($reqSkills) > 0 ? ($skillRatioSum / count($reqSkills)) : 75.0;

    // E: Education eligibility
    $eligibleDegrees = array_map('trim', explode(',', strtolower((string)($job['eligible_degrees'] ?? 'bca,bit,bsc csit'))));
    $studentDegree = strtolower(trim((string)$profile['degree']));
    $eligible = in_array($studentDegree, $eligibleDegrees, true) || in_array('any', $eligibleDegrees, true);
    $E = $eligible ? 100.0 : 35.0;

    // L: Location preference
    $jobLoc = strtolower(trim((string)$job['location']));
    $stuLoc = strtolower(trim((string)$profile['location']));
    $L = ($jobLoc === 'remote' || $jobLoc === $stuLoc) ? 100.0 : 65.0;

    // P: Project relevance
    $pStmt = $pdo->prepare("SELECT title, tech_stack FROM student_projects WHERE student_id = ?");
    $pStmt->execute([$studentId]);
    $projText = '';
    foreach ($pStmt->fetchAll() as $p) {
        $projText .= ' ' . strtolower($p['title'] . ' ' . $p['tech_stack']);
    }
    $hits = 0;
    foreach ($reqSkills as $rs) {
        $kw = strtolower(explode(' ', $rs['name'])[0]);
        if ($kw !== '' && strpos($projText, $kw) !== false) $hits++;
    }
    $P = count($reqSkills) > 0 ? min(100.0, 35.0 + ($hits / count($reqSkills)) * 65.0) : 70.0;

    $J = (int)round(0.60 * $S + 0.20 * $E + 0.10 * $L + 0.10 * $P);
    return [
        'J' => $J, 'S' => (int)round($S), 'E' => (int)round($E),
        'L' => (int)round($L), 'P' => (int)round($P),
        'eligible' => $eligible, 'skills' => $reqSkills
    ];
}

function add_notification(PDO $pdo, int $userId, string $message): void {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->execute([$userId, $message]);
}

function validate_uploaded_image(array $file, string $destSubdir): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'File exceeds 2MB size limit.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, or WEBP images are allowed.'];
    }
    $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    $relDir = 'assets/uploads/' . trim($destSubdir, '/');
    $absDir = dirname(__DIR__) . '/' . $relDir;
    if (!is_dir($absDir)) mkdir($absDir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $absDir . '/' . $filename)) {
        return ['ok' => false, 'error' => 'Unable to store uploaded file.'];
    }
    return ['ok' => true, 'path' => $relDir . '/' . $filename];
}
