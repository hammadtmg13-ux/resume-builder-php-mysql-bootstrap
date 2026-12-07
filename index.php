<?php
// ResumeCraft - Dashboard: My Resumes
require_once __DIR__ . '/config.php';

$resumes = get_resumes($pdo);
$stats = get_stats($pdo);
$templates = get_templates();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResumeCraft - My Resumes</title>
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
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">My Resumes</h1>
            <p class="text-muted mb-0">Build a job winning resume in minutes, pick a template, add your details, and print or download it.</p>
        </div>
        <a href="builder.php" class="btn btn-primary rc-btn"><i class="bi bi-plus-lg"></i> Create New Resume</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-file-earmark-text"></i></div>
                    <div class="stat-number"><?php echo $stats['resumes_created']; ?></div>
                    <div class="text-muted small">Resumes Created</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-layout-text-window"></i></div>
                    <div class="stat-number"><?php echo $stats['templates']; ?></div>
                    <div class="text-muted small">Templates</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-download"></i></div>
                    <div class="stat-number"><?php echo $stats['downloads']; ?></div>
                    <div class="text-muted small">Downloads</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number"><?php echo $stats['completion']; ?>%</div>
                    <div class="text-muted small">Profile Completion</div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-info" style="width: <?php echo $stats['completion']; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($resumes as $r): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card resume-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="badge bg-primary-subtle text-primary"><?php echo e(ucfirst($r['template'])); ?> Template</span>
                        <span class="text-muted small"><?php echo e(date('M j, Y', strtotime($r['updated_at']))); ?></span>
                    </div>
                    <h5 class="fw-bold mt-3 mb-1"><?php echo e($r['name']); ?></h5>
                    <p class="text-muted mb-2"><?php echo e($r['job_title']); ?></p>
                    <p class="small text-muted mb-3"><i class="bi bi-envelope"></i> <?php echo e($r['email']); ?> &nbsp; <i class="bi bi-geo-alt"></i> <?php echo e($r['location']); ?></p>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Profile completion</span>
                        <span class="fw-semibold"><?php echo (int) $r['completion']; ?>%</span>
                    </div>
                    <div class="progress mb-3" style="height: 6px;">
                        <div class="progress-bar" style="width: <?php echo (int) $r['completion']; ?>%"></div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="builder.php?id=<?php echo (int) $r['id']; ?>" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-pencil"></i> Edit</a>
                        <a href="preview.php?id=<?php echo (int) $r['id']; ?>" class="btn btn-outline-secondary btn-sm flex-fill"><i class="bi bi-eye"></i> Preview</a>
                        <a href="delete_resume.php?id=<?php echo (int) $r['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this resume?')"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card mt-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Start from a template</h5>
                <p class="text-muted mb-0">Modern, Classic or Minimal. Pick one and your resume updates instantly.</p>
            </div>
            <a href="templates.php" class="btn btn-outline-primary">Browse Templates <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<footer class="text-center text-muted small py-3">ResumeCraft - Build a resume that gets noticed.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
