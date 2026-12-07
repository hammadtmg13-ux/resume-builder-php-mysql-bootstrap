-- ResumeCraft - Resume Builder
-- Database: resumecraft_db
-- Tables: resumes, experience, education, skills

CREATE DATABASE IF NOT EXISTS resumecraft_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resumecraft_db;

CREATE TABLE IF NOT EXISTS resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    job_title VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    location VARCHAR(255) DEFAULT NULL,
    linkedin VARCHAR(255) DEFAULT NULL,
    summary TEXT DEFAULT NULL,
    template VARCHAR(20) NOT NULL DEFAULT 'modern',
    color VARCHAR(20) NOT NULL DEFAULT 'blue',
    completion INT NOT NULL DEFAULT 0,
    downloads INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    company VARCHAR(255) DEFAULT NULL,
    start_date VARCHAR(50) DEFAULT NULL,
    end_date VARCHAR(50) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    degree VARCHAR(255) NOT NULL,
    school VARCHAR(255) DEFAULT NULL,
    start_date VARCHAR(50) DEFAULT NULL,
    end_date VARCHAR(50) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    level INT NOT NULL DEFAULT 50,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- Sample resume: Hammad Khan, Web Developer. No job experience is invented.
INSERT INTO resumes (id, title, name, job_title, email, phone, location, linkedin, summary, template, color, completion, downloads, created_at, updated_at) VALUES
(1, 'Hammad Khan - Web Developer', 'Hammad Khan', 'Web Developer', 'hammadtmg13@gmail.com', '+92 344 3842618', 'Peshawar, Pakistan', 'linkedin.com/in/hammad-khan-web-developer', 'Computer Science student at City University of Science and Information Technology, Peshawar, and a web developer who builds small, practical web projects with HTML, CSS, JavaScript, Bootstrap, PHP and MySQL. I have built 23 web projects and shared them on GitHub and LinkedIn, and I am looking for a junior web developer role or internship where I can keep learning and shipping real work.', 'modern', 'blue', 96, 21, '2026-12-05 02:11:00', '2026-12-05 02:11:00');

INSERT INTO education (resume_id, degree, school, start_date, end_date, description) VALUES
(1, 'BS Computer Science', 'City University of Science and Information Technology, Peshawar', 'Sep 2024', 'Sep 2028', 'Grade A'),
(1, 'Certificate in IT (Web Development)', 'NAVTTC', 'May 2026', 'May 2026', 'Credential ID 0173331');

INSERT INTO skills (resume_id, name, level) VALUES
(1, 'HTML', 90),
(1, 'CSS', 85),
(1, 'JavaScript', 80),
(1, 'Bootstrap', 85),
(1, 'PHP', 80),
(1, 'MySQL', 75),
(1, 'React', 70),
(1, 'Git', 80),
(1, 'GitHub', 80);
