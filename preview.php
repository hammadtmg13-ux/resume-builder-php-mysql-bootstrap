<?php
// ResumeCraft - Printable resume preview (clean one or two page print)
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;
$resume = get_resume($pdo, $id);
if (!$resume) {
    $resume = sample_resume();
}
$template = isset($_GET['template']) ? $_GET['template'] : $resume['template'];
$color = isset($_GET['color']) ? $_GET['color'] : $resume['color'];
if (!in_array($template, ['modern', 'classic', 'minimal'], true)) {
    $template = 'modern';
}
if (!in_array($color, ['blue', 'green', 'purple', 'orange'], true)) {
    $color = 'blue';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($resume['name']); ?> - Resume Preview</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="preview-page">
<div class="container py-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to My Resumes</a>
        <div class="d-flex gap-2">
            <a href="builder.php?id=<?php echo (int) $resume['id']; ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Edit in Builder</a>
            <button type="button" class="btn btn-primary btn-sm rc-btn" onclick="window.print()"><i class="bi bi-printer"></i> Print / Download</button>
        </div>
    </div>
</div>

<div class="resume-sheet print-sheet tpl-<?php echo e($template); ?>" data-color="<?php echo e($color); ?>">
    <div class="resume-header">
        <div>
            <h2 class="resume-name"><?php echo e($resume['name']); ?></h2>
            <div class="resume-title"><?php echo e($resume['job_title']); ?></div>
        </div>
        <div class="resume-contact">
            <div><?php echo e($resume['email']); ?></div>
            <div><?php echo e($resume['phone']); ?></div>
            <div><?php echo e($resume['location']); ?></div>
            <div><?php echo e($resume['linkedin']); ?></div>
        </div>
    </div>
    <div class="resume-body">
        <div class="resume-section">
            <h3 class="resume-section-title">Summary</h3>
            <p><?php echo e($resume['summary']); ?></p>
        </div>
        <?php if (!empty($resume['experience'])): ?>
        <div class="resume-section">
            <h3 class="resume-section-title">Experience</h3>
            <?php foreach ($resume['experience'] as $exp): ?>
            <div class="resume-entry">
                <div class="d-flex justify-content-between">
                    <strong><?php echo e($exp['job_title']); ?></strong>
                    <span class="text-muted"><?php echo e($exp['start_date']); ?> - <?php echo e($exp['end_date']); ?></span>
                </div>
                <div class="text-muted"><?php echo e($exp['company']); ?></div>
                <p class="mb-0"><?php echo e($exp['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="resume-section">
            <h3 class="resume-section-title">Education</h3>
            <?php foreach ($resume['education'] as $edu): ?>
            <div class="resume-entry">
                <div class="d-flex justify-content-between">
                    <strong><?php echo e($edu['degree']); ?></strong>
                    <span class="text-muted"><?php echo e($edu['start_date']); ?> - <?php echo e($edu['end_date']); ?></span>
                </div>
                <div class="text-muted"><?php echo e($edu['school']); ?></div>
                <p class="mb-0"><?php echo e($edu['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="resume-section">
            <h3 class="resume-section-title">Skills</h3>
            <div class="resume-skills">
                <?php foreach ($resume['skills'] as $sk): ?>
                <span class="resume-skill"><?php echo e($sk['name']); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if (!empty($resume['projects'])): ?>
        <div class="resume-section">
            <h3 class="resume-section-title">Projects</h3>
            <ul class="resume-projects">
                <?php foreach ($resume['projects'] as $project): ?>
                <li><?php echo e($project); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
