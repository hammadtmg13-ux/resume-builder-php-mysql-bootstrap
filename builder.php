<?php
// ResumeCraft - Resume Builder with live preview
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;
$resume = get_resume($pdo, $id);
if (!$resume) {
    $resume = sample_resume();
}
$templates = get_templates();
$colors = get_colors();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResumeCraft - Build Your Resume</title>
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
            <span class="user-chip"><span class="avatar-circle">HK</span> Hammad Khan</span>
        </div>
    </div>
</nav>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center px-2 mb-3">
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-pencil-square"></i> Resume Builder</h1>
        <div class="d-flex gap-2">
            <a href="preview.php?id=<?php echo (int) $resume['id']; ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> Full Preview</a>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print / Download</button>
            <button type="submit" form="resumeForm" class="btn btn-primary btn-sm rc-btn"><i class="bi bi-save"></i> Save Resume</button>
        </div>
    </div>

    <div class="row g-4 px-2">
        <div class="col-lg-6">
            <form id="resumeForm" method="post" action="save_resume.php">
                <input type="hidden" name="id" value="<?php echo (int) $resume['id']; ?>">
                <input type="hidden" name="template" id="templateInput" value="<?php echo e($resume['template']); ?>">
                <input type="hidden" name="color" id="colorInput" value="<?php echo e($resume['color']); ?>">

                <div class="card mb-3">
                    <div class="card-header fw-bold"><i class="bi bi-palette"></i> Template</div>
                    <div class="card-body">
                        <div class="row g-2" id="templatePicker">
                            <?php foreach ($templates as $key => $t): ?>
                            <div class="col-4">
                                <button type="button" class="template-option w-100 <?php echo $resume['template'] === $key ? 'active' : ''; ?>" data-template="<?php echo $key; ?>">
                                    <span class="template-mini tpl-<?php echo $key; ?>"></span>
                                    <span class="fw-semibold d-block mt-1"><?php echo e($t['name']); ?></span>
                                    <small class="text-muted"><?php echo e($t['desc']); ?></small>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold mb-1">Accent colour</label>
                            <div class="d-flex gap-2" id="colorPicker">
                                <?php foreach ($colors as $key => $hex): ?>
                                <button type="button" class="color-swatch <?php echo $resume['color'] === $key ? 'active' : ''; ?>" data-color="<?php echo $key; ?>" style="background: <?php echo $hex; ?>" title="<?php echo ucfirst($key); ?>"></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-bold"><i class="bi bi-person"></i> Personal Details</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" data-preview="name" value="<?php echo e($resume['name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Job Title</label>
                                <input type="text" class="form-control" name="job_title" data-preview="job_title" value="<?php echo e($resume['job_title']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" data-preview="email" value="<?php echo e($resume['email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" data-preview="phone" value="<?php echo e($resume['phone']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" data-preview="location" value="<?php echo e($resume['location']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">LinkedIn</label>
                                <input type="text" class="form-control" name="linkedin" data-preview="linkedin" value="<?php echo e($resume['linkedin']); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Professional Summary</label>
                                <textarea class="form-control" name="summary" rows="4" data-preview="summary"><?php echo e($resume['summary']); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-briefcase"></i> Experience</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addExperience"><i class="bi bi-plus-lg"></i> Add Experience</button>
                    </div>
                    <div class="card-body" id="experienceList">
                        <?php if (empty($resume['experience'])): ?>
                        <p class="text-muted small mb-0" id="noExperienceNote">No experience added yet. Click Add Experience to add a job.</p>
                        <?php endif; ?>
                        <?php foreach ($resume['experience'] as $i => $exp): ?>
                        <div class="exp-entry border rounded p-3 mb-2">
                            <div class="row g-2">
                                <div class="col-md-6"><label class="form-label">Job Title</label><input type="text" class="form-control" name="exp_title[]" value="<?php echo e($exp['job_title']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Company</label><input type="text" class="form-control" name="exp_company[]" value="<?php echo e($exp['company']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Start Date</label><input type="text" class="form-control" name="exp_start[]" value="<?php echo e($exp['start_date']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">End Date</label><input type="text" class="form-control" name="exp_end[]" value="<?php echo e($exp['end_date']); ?>"></div>
                                <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="exp_desc[]" rows="2"><?php echo e($exp['description']); ?></textarea></div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-entry"><i class="bi bi-trash"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-mortarboard"></i> Education</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addEducation"><i class="bi bi-plus-lg"></i> Add Education</button>
                    </div>
                    <div class="card-body" id="educationList">
                        <?php foreach ($resume['education'] as $edu): ?>
                        <div class="edu-entry border rounded p-3 mb-2">
                            <div class="row g-2">
                                <div class="col-md-6"><label class="form-label">Degree</label><input type="text" class="form-control" name="edu_degree[]" value="<?php echo e($edu['degree']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">School</label><input type="text" class="form-control" name="edu_school[]" value="<?php echo e($edu['school']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Start Date</label><input type="text" class="form-control" name="edu_start[]" value="<?php echo e($edu['start_date']); ?>"></div>
                                <div class="col-md-6"><label class="form-label">End Date</label><input type="text" class="form-control" name="edu_end[]" value="<?php echo e($edu['end_date']); ?>"></div>
                                <div class="col-12"><label class="form-label">Details</label><input type="text" class="form-control" name="edu_desc[]" value="<?php echo e($edu['description']); ?>"></div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-entry"><i class="bi bi-trash"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-bold"><i class="bi bi-stars"></i> Skills</div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-3" id="skillChips">
                            <?php foreach ($resume['skills'] as $sk): ?>
                            <span class="skill-chip" data-skill="<?php echo e($sk['name']); ?>">
                                <?php echo e($sk['name']); ?> <span class="skill-level"><?php echo (int) $sk['level']; ?>%</span>
                                <button type="button" class="skill-remove" title="Remove skill">&times;</button>
                                <input type="hidden" name="skill_name[]" value="<?php echo e($sk['name']); ?>">
                                <input type="hidden" name="skill_level[]" value="<?php echo (int) $sk['level']; ?>">
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="row g-2">
                            <div class="col-7">
                                <input type="text" class="form-control" id="newSkillName" placeholder="Add a skill, e.g. React">
                            </div>
                            <div class="col-3">
                                <select class="form-select" id="newSkillLevel">
                                    <option value="50">Beginner 50%</option>
                                    <option value="70">Intermediate 70%</option>
                                    <option value="85" selected>Advanced 85%</option>
                                    <option value="95">Expert 95%</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-primary w-100" id="addSkill"><i class="bi bi-plus-lg"></i> Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-bold"><i class="bi bi-kanban"></i> Projects</div>
                    <div class="card-body">
                        <label class="form-label">List your projects, one per line</label>
                        <textarea class="form-control" name="projects" rows="7" data-preview="projects"><?php echo e(implode("\n", $resume['projects'])); ?></textarea>
                        <small class="text-muted">Hammad has 23 web projects, including LinkShort, PaletteCraft, SecureVault, TypeFlow, NovaVerse and QuizMaster.</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rc-btn mb-4"><i class="bi bi-save"></i> Save Resume</button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="sticky-top" style="top: 16px;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-eye"></i> Live Preview</h2>
                    <span class="badge bg-success" id="previewBadge">Updates as you type</span>
                </div>
                <div id="livePreview" class="resume-sheet tpl-<?php echo e($resume['template']); ?>" data-color="<?php echo e($resume['color']); ?>">
                    <div class="resume-header">
                        <div>
                            <h2 class="resume-name" data-bind="name"><?php echo e($resume['name']); ?></h2>
                            <div class="resume-title" data-bind="job_title"><?php echo e($resume['job_title']); ?></div>
                        </div>
                        <div class="resume-contact">
                            <div data-bind="email"><?php echo e($resume['email']); ?></div>
                            <div data-bind="phone"><?php echo e($resume['phone']); ?></div>
                            <div data-bind="location"><?php echo e($resume['location']); ?></div>
                            <div data-bind="linkedin"><?php echo e($resume['linkedin']); ?></div>
                        </div>
                    </div>
                    <div class="resume-body">
                        <div class="resume-section">
                            <h3 class="resume-section-title">Summary</h3>
                            <p data-bind="summary"><?php echo e($resume['summary']); ?></p>
                        </div>
                        <div class="resume-section" id="previewExperience">
                            <h3 class="resume-section-title">Experience</h3>
                            <div data-bind="experience"></div>
                        </div>
                        <div class="resume-section">
                            <h3 class="resume-section-title">Education</h3>
                            <div data-bind="education"></div>
                        </div>
                        <div class="resume-section">
                            <h3 class="resume-section-title">Skills</h3>
                            <div class="resume-skills" data-bind="skills"></div>
                        </div>
                        <div class="resume-section">
                            <h3 class="resume-section-title">Projects</h3>
                            <ul class="resume-projects" data-bind="projects"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
