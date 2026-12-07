<?php
// ResumeCraft - Template Gallery: Modern, Classic, Minimal
require_once __DIR__ . '/config.php';

$templates = get_templates();
$colors = get_colors();
$resume = sample_resume();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResumeCraft - Templates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark rc-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-file-earmark-person"></i> ResumeCraft</a>
        <div class="d-flex align-items-center gap-3">
            <a class="nav-link text-white" href="index.php">My Resumes</a>
            <a class="nav-link text-white" href="templates.php">Templates</a>
            <a class="btn btn-light btn-sm fw-semibold" href="builder.php"><i class="bi bi-plus-lg"></i> New Resume</a>
            <span class="user-chip"><span class="avatar-circle">HK</span> Hammad Khan</span>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h1 class="h3 fw-bold mb-1">Choose a Template</h1>
    <p class="text-muted mb-4">Three professional templates. Pick one with a click and start building, your preview updates instantly in the builder.</p>

    <div class="row g-4">
        <?php foreach ($templates as $key => $t): ?>
        <div class="col-md-4">
            <div class="card template-card h-100">
                <div class="card-body">
                    <div class="template-preview tpl-<?php echo $key; ?>" data-color="blue">
                        <div class="resume-header">
                            <div>
                                <h2 class="resume-name"><?php echo e($resume['name']); ?></h2>
                                <div class="resume-title"><?php echo e($resume['job_title']); ?></div>
                            </div>
                            <div class="resume-contact">
                                <div><?php echo e($resume['email']); ?></div>
                                <div><?php echo e($resume['phone']); ?></div>
                                <div><?php echo e($resume['location']); ?></div>
                            </div>
                        </div>
                        <div class="resume-body">
                            <div class="resume-section">
                                <h3 class="resume-section-title">Summary</h3>
                                <p class="template-summary">Computer Science student and web developer with 23 web projects built in HTML, CSS, JavaScript, Bootstrap, PHP and MySQL.</p>
                            </div>
                            <div class="resume-section">
                                <h3 class="resume-section-title">Education</h3>
                                <p class="mb-1"><strong>BS Computer Science</strong><br>City University of Science and Information Technology, Sep 2024 - Sep 2028, Grade A</p>
                            </div>
                            <div class="resume-section">
                                <h3 class="resume-section-title">Skills</h3>
                                <div class="resume-skills">
                                    <span class="resume-skill">HTML</span>
                                    <span class="resume-skill">CSS</span>
                                    <span class="resume-skill">JavaScript</span>
                                    <span class="resume-skill">PHP</span>
                                    <span class="resume-skill">MySQL</span>
                                    <span class="resume-skill">React</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5 class="fw-bold mt-3 mb-1"><?php echo e($t['name']); ?></h5>
                    <p class="text-muted small mb-3"><?php echo e($t['desc']); ?></p>
                    <a href="builder.php?id=1&amp;template=<?php echo $key; ?>" class="btn btn-primary w-100 rc-btn">Use <?php echo e($t['name']); ?> Template</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-2"><i class="bi bi-palette"></i> Accent colours</h5>
            <p class="text-muted small mb-3">Every template works with four accent colours. Change the colour in the builder with one click.</p>
            <div class="d-flex gap-2">
                <?php foreach ($colors as $key => $hex): ?>
                <span class="color-swatch" style="background: <?php echo $hex; ?>" title="<?php echo ucfirst($key); ?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<footer class="text-center text-muted small py-3">ResumeCraft - Build a resume that gets noticed.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
