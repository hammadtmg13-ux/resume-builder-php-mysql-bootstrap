# ResumeCraft - Resume Builder

Build a job winning resume in minutes. Pick a template, fill in your details, watch the live preview update as you type, then print or download your resume.

## Features

- Dashboard with saved resumes and stats: resumes created, templates, downloads, profile completion
- Resume builder with form sections for Personal Details, Experience, Education, Skills and Projects
- Live preview panel beside the form that updates as you type
- 3 templates: Modern, Classic and Minimal, switch with one click
- 4 accent colours: Blue, Green, Purple and Orange
- Add and remove multiple experience and education entries
- Skills as chips with a level, add and remove with one click
- Save resumes to MySQL, load a saved resume back into the builder, delete resumes
- Print stylesheet so the resume prints cleanly on one or two pages, plus a Print / Download button
- Sample resume pre-loaded for Hammad Khan, Web Developer, with his real education, skills and 23 projects

## Tech Stack

HTML, CSS, JavaScript, Bootstrap 5, MySQL and PHP (PDO).

## Files

- `index.php` - Dashboard: My Resumes list and stats
- `builder.php` - Resume builder form with live preview
- `templates.php` - Template gallery: Modern, Classic, Minimal
- `preview.php` - Printable resume preview page
- `save_resume.php` - Saves a resume and its sections to MySQL
- `delete_resume.php` - Deletes a resume and its sections
- `config.php` - Database connection (PDO) and sample data
- `database.sql` - Database and tables with the sample resume
- `README.md` - This file
- `assets/css/style.css` - Styles, template layouts and print stylesheet
- `assets/js/script.js` - Live preview, template and colour switching, dynamic sections

## Setup

1. Create the database and tables:
   `mysql -u root -p < database.sql`
2. Check the database settings in `config.php` if your MySQL login is different.
3. Serve the folder with PHP:
   `php -S localhost:8000`
4. Open `http://localhost:8000/index.php` in your browser.

If MySQL is not connected, the app runs in demo mode with the sample resume.

## Database

Database: `resumecraft_db`

- `resumes` - title, name, job title, email, phone, location, LinkedIn, summary, template, colour, completion, downloads
- `experience` - job title, company, dates and description, linked to a resume
- `education` - degree, school, dates and details, linked to a resume
- `skills` - skill name and level, linked to a resume

## Sample Data

The sample resume is for Hammad Khan, Web Developer, Peshawar, Pakistan.

- Education: BS Computer Science, City University of Science and Information Technology, Sep 2024 - Sep 2028, Grade A; NAVTTC Certificate in IT (Web Development), May 2026
- Skills: HTML, CSS, JavaScript, Bootstrap, PHP, MySQL, React, Git, GitHub
- Projects: 23 web projects, including LinkShort, PaletteCraft, SecureVault, TypeFlow, NovaVerse and QuizMaster
- No job experience is invented. The experience section starts empty.

Dashboard stats: 12 resumes created, 3 templates, 48 downloads, 96% profile completion.

## Author

Hammad Khan - Web Developer
- GitHub: https://github.com/hammadtmg13-ux
- LinkedIn: https://www.linkedin.com/in/hammad-khan-web-developer/
- Portfolio: https://hammadtmg13-ux.github.io/Personal-Portfolio/
