<?php
// ResumeCraft - Save a resume and its sections to MySQL
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$jobTitle = trim($_POST['job_title'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? '');
$linkedin = trim($_POST['linkedin'] ?? '');
$summary = trim($_POST['summary'] ?? '');
$template = $_POST['template'] ?? 'modern';
$color = $_POST['color'] ?? 'blue';
if (!in_array($template, ['modern', 'classic', 'minimal'], true)) {
    $template = 'modern';
}
if (!in_array($color, ['blue', 'green', 'purple', 'orange'], true)) {
    $color = 'blue';
}
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$title = $name !== '' ? $name . ' - ' . $jobTitle : 'Untitled Resume';

// Simple profile completion: count the filled sections.
$filled = 0;
foreach ([$name, $jobTitle, $email, $phone, $location, $summary] as $field) {
    if ($field !== '') {
        $filled++;
    }
}
$completion = (int) round(($filled / 6) * 60)
    + (!empty($_POST['edu_degree']) ? 20 : 0)
    + (!empty($_POST['skill_name']) ? 20 : 0);
if ($completion > 100) {
    $completion = 100;
}

if ($pdo) {
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE resumes SET title = ?, name = ?, job_title = ?, email = ?, phone = ?, location = ?, linkedin = ?, summary = ?, template = ?, color = ?, completion = ? WHERE id = ?');
        $stmt->execute([$title, $name, $jobTitle, $email, $phone, $location, $linkedin, $summary, $template, $color, $completion, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO resumes (title, name, job_title, email, phone, location, linkedin, summary, template, color, completion, downloads) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)');
        $stmt->execute([$title, $name, $jobTitle, $email, $phone, $location, $linkedin, $summary, $template, $color, $completion]);
        $id = (int) $pdo->lastInsertId();
    }

    // Replace the sections with the submitted ones.
    $pdo->prepare('DELETE FROM experience WHERE resume_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM education WHERE resume_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM skills WHERE resume_id = ?')->execute([$id]);

    $expTitles = $_POST['exp_title'] ?? [];
    $expStmt = $pdo->prepare('INSERT INTO experience (resume_id, job_title, company, start_date, end_date, description) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($expTitles as $i => $expTitle) {
        $expTitle = trim($expTitle);
        if ($expTitle === '') {
            continue;
        }
        $expStmt->execute([
            $id,
            $expTitle,
            trim($_POST['exp_company'][$i] ?? ''),
            trim($_POST['exp_start'][$i] ?? ''),
            trim($_POST['exp_end'][$i] ?? ''),
            trim($_POST['exp_desc'][$i] ?? ''),
        ]);
    }

    $eduDegrees = $_POST['edu_degree'] ?? [];
    $eduStmt = $pdo->prepare('INSERT INTO education (resume_id, degree, school, start_date, end_date, description) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($eduDegrees as $i => $degree) {
        $degree = trim($degree);
        if ($degree === '') {
            continue;
        }
        $eduStmt->execute([
            $id,
            $degree,
            trim($_POST['edu_school'][$i] ?? ''),
            trim($_POST['edu_start'][$i] ?? ''),
            trim($_POST['edu_end'][$i] ?? ''),
            trim($_POST['edu_desc'][$i] ?? ''),
        ]);
    }

    $skillNames = $_POST['skill_name'] ?? [];
    $skillStmt = $pdo->prepare('INSERT INTO skills (resume_id, name, level) VALUES (?, ?, ?)');
    foreach ($skillNames as $i => $skillName) {
        $skillName = trim($skillName);
        if ($skillName === '') {
            continue;
        }
        $level = (int) ($_POST['skill_level'][$i] ?? 50);
        if ($level < 0) {
            $level = 0;
        }
        if ($level > 100) {
            $level = 100;
        }
        $skillStmt->execute([$id, $skillName, $level]);
    }
}

// In demo mode there is no database, so just go back to the dashboard.
header('Location: index.php?saved=1');
exit;
