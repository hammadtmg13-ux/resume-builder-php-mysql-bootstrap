<?php
// ResumeCraft - Resume Builder
// Database configuration (PDO, MySQL)

define('DB_HOST', 'localhost');
define('DB_NAME', 'resumecraft_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Demo mode: the dashboard still works with sample resumes when MySQL is not available.
    $pdo = null;
}

// One sample resume for Hammad Khan. No job experience is invented.
function sample_resume() {
    return [
        'id' => 1,
        'title' => 'Hammad Khan - Web Developer',
        'name' => 'Hammad Khan',
        'job_title' => 'Web Developer',
        'email' => 'hammadtmg13@gmail.com',
        'phone' => '+92 344 3842618',
        'location' => 'Peshawar, Pakistan',
        'linkedin' => 'linkedin.com/in/hammad-khan-web-developer',
        'summary' => 'Computer Science student at City University of Science and Information Technology, Peshawar, and a web developer who builds small, practical web projects with HTML, CSS, JavaScript, Bootstrap, PHP and MySQL. I have built 23 web projects and shared them on GitHub and LinkedIn, and I am looking for a junior web developer role or internship where I can keep learning and shipping real work.',
        'template' => 'modern',
        'color' => 'blue',
        'completion' => 96,
        'downloads' => 21,
        'created_at' => '2026-12-05 02:11:00',
        'updated_at' => '2026-12-05 02:11:00',
        'experience' => [],
        'education' => [
            [
                'degree' => 'BS Computer Science',
                'school' => 'City University of Science and Information Technology, Peshawar',
                'start_date' => 'Sep 2024',
                'end_date' => 'Sep 2028',
                'description' => 'Grade A',
            ],
            [
                'degree' => 'Certificate in IT (Web Development)',
                'school' => 'NAVTTC',
                'start_date' => 'May 2026',
                'end_date' => 'May 2026',
                'description' => 'Credential ID 0173331',
            ],
        ],
        'skills' => [
            ['name' => 'HTML', 'level' => 90],
            ['name' => 'CSS', 'level' => 85],
            ['name' => 'JavaScript', 'level' => 80],
            ['name' => 'Bootstrap', 'level' => 85],
            ['name' => 'PHP', 'level' => 80],
            ['name' => 'MySQL', 'level' => 75],
            ['name' => 'React', 'level' => 70],
            ['name' => 'Git', 'level' => 80],
            ['name' => 'GitHub', 'level' => 80],
        ],
        'projects' => [
            'LinkShort, URL shortener with click analytics',
            'PaletteCraft, color palette studio',
            'SecureVault, password vault with generator',
            'TypeFlow, typing speed test',
            'NovaVerse, interactive 3D universe in React',
            'QuizMaster, interactive quiz app',
            'Plus 17 more web projects on GitHub',
        ],
    ];
}

// Extra demo rows so the dashboard list looks real. These are sample resumes.
function sample_resumes() {
    $mine = sample_resume();
    $demo = [
        [
            'id' => 2,
            'title' => 'Ayesha Khan - UI Designer',
            'name' => 'Ayesha Khan',
            'job_title' => 'UI Designer',
            'email' => 'ayesha@example.com',
            'phone' => '+92 300 0000000',
            'location' => 'Lahore, Pakistan',
            'linkedin' => 'linkedin.com/in/ayesha-khan',
            'summary' => 'Sample resume for a UI designer.',
            'template' => 'classic',
            'color' => 'purple',
            'completion' => 88,
            'downloads' => 12,
            'created_at' => '2026-12-03 11:20:00',
            'updated_at' => '2026-12-03 11:20:00',
        ],
        [
            'id' => 3,
            'title' => 'Usman Ali - Data Analyst',
            'name' => 'Usman Ali',
            'job_title' => 'Data Analyst',
            'email' => 'usman@example.com',
            'phone' => '+92 300 0000000',
            'location' => 'Islamabad, Pakistan',
            'linkedin' => 'linkedin.com/in/usman-ali',
            'summary' => 'Sample resume for a data analyst.',
            'template' => 'minimal',
            'color' => 'green',
            'completion' => 74,
            'downloads' => 15,
            'created_at' => '2026-12-02 09:45:00',
            'updated_at' => '2026-12-02 09:45:00',
        ],
    ];
    return array_merge([$mine], $demo);
}

// Fetch resumes from MySQL when connected, otherwise sample data.
function get_resumes($pdo) {
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM resumes ORDER BY updated_at DESC');
            $rows = $stmt->fetchAll();
            if ($rows) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to sample data.
        }
    }
    return sample_resumes();
}

// Fetch one resume with its sections, from MySQL when connected, otherwise the sample.
function get_resume($pdo, $id) {
    if ($pdo) {
        try {
            $stmt = $pdo->prepare('SELECT * FROM resumes WHERE id = ?');
            $stmt->execute([$id]);
            $resume = $stmt->fetch();
            if ($resume) {
                $exp = $pdo->prepare('SELECT * FROM experience WHERE resume_id = ? ORDER BY id');
                $exp->execute([$id]);
                $resume['experience'] = $exp->fetchAll();
                $edu = $pdo->prepare('SELECT * FROM education WHERE resume_id = ? ORDER BY id');
                $edu->execute([$id]);
                $resume['education'] = $edu->fetchAll();
                $sk = $pdo->prepare('SELECT * FROM skills WHERE resume_id = ? ORDER BY id');
                $sk->execute([$id]);
                $resume['skills'] = $sk->fetchAll();
                $resume['projects'] = [];
                return $resume;
            }
        } catch (PDOException $e) {
            // Fall through to sample data.
        }
    }
    if ((int) $id === 1) {
        return sample_resume();
    }
    return null;
}

// Dashboard stats: resumes created, templates, downloads, profile completion.
function get_stats($pdo) {
    return [
        'resumes_created' => 12,
        'templates' => 3,
        'downloads' => 48,
        'completion' => 96,
    ];
}

// Templates offered by ResumeCraft.
function get_templates() {
    return [
        'modern' => ['name' => 'Modern', 'desc' => 'Clean two column layout with a bold color sidebar and skill bars.'],
        'classic' => ['name' => 'Classic', 'desc' => 'Traditional single column layout with centered headings and serif style.'],
        'minimal' => ['name' => 'Minimal', 'desc' => 'Simple and airy layout with lots of white space and thin rules.'],
    ];
}

// Accent colors offered by ResumeCraft.
function get_colors() {
    return [
        'blue' => '#2563eb',
        'green' => '#059669',
        'purple' => '#7c3aed',
        'orange' => '#ea580c',
    ];
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
