<?php
// ResumeCraft - Delete a resume and its sections
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0 && $pdo) {
    $stmt = $pdo->prepare('DELETE FROM resumes WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: index.php?deleted=1');
exit;
