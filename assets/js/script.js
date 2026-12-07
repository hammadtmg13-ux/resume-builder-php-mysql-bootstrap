// ResumeCraft - Live preview, templates, colours, dynamic sections
(function () {
    'use strict';

    var form = document.getElementById('resumeForm');
    var preview = document.getElementById('livePreview');
    if (!form || !preview) {
        return;
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fieldValue(name) {
        var el = form.querySelector('[name="' + name + '"]');
        return el ? el.value : '';
    }

    // Simple text bindings: name, job title, email, phone, location, linkedin, summary.
    function renderSimple() {
        var binds = preview.querySelectorAll('[data-bind]');
        binds.forEach(function (target) {
            var key = target.getAttribute('data-bind');
            if (['experience', 'education', 'skills', 'projects'].indexOf(key) !== -1) {
                return;
            }
            target.textContent = fieldValue(key);
        });
    }

    // Experience entries from the form, rendered into the preview.
    function renderExperience() {
        var target = preview.querySelector('[data-bind="experience"]');
        if (!target) {
            return;
        }
        var entries = form.querySelectorAll('.exp-entry');
        if (entries.length === 0) {
            target.innerHTML = '<p class="text-muted">No experience added yet.</p>';
            return;
        }
        var html = '';
        entries.forEach(function (entry) {
            var title = entry.querySelector('[name="exp_title[]"]').value;
            var company = entry.querySelector('[name="exp_company[]"]').value;
            var start = entry.querySelector('[name="exp_start[]"]').value;
            var end = entry.querySelector('[name="exp_end[]"]').value;
            var desc = entry.querySelector('[name="exp_desc[]"]').value;
            if (!title && !company) {
                return;
            }
            var dates = [start, end].filter(Boolean).join(' - ');
            html += '<div class="resume-entry"><div class="d-flex justify-content-between"><strong>'
                + escapeHtml(title) + '</strong><span class="text-muted">' + escapeHtml(dates)
                + '</span></div><div class="text-muted">' + escapeHtml(company)
                + '</div><p class="mb-0">' + escapeHtml(desc) + '</p></div>';
        });
        target.innerHTML = html || '<p class="text-muted">No experience added yet.</p>';
    }

    // Education entries from the form, rendered into the preview.
    function renderEducation() {
        var target = preview.querySelector('[data-bind="education"]');
        if (!target) {
            return;
        }
        var entries = form.querySelectorAll('.edu-entry');
        if (entries.length === 0) {
            target.innerHTML = '<p class="text-muted">No education added yet.</p>';
            return;
        }
        var html = '';
        entries.forEach(function (entry) {
            var degree = entry.querySelector('[name="edu_degree[]"]').value;
            var school = entry.querySelector('[name="edu_school[]"]').value;
            var start = entry.querySelector('[name="edu_start[]"]').value;
            var end = entry.querySelector('[name="edu_end[]"]').value;
            var desc = entry.querySelector('[name="edu_desc[]"]').value;
            if (!degree && !school) {
                return;
            }
            var dates = [start, end].filter(Boolean).join(' - ');
            html += '<div class="resume-entry"><div class="d-flex justify-content-between"><strong>'
                + escapeHtml(degree) + '</strong><span class="text-muted">' + escapeHtml(dates)
                + '</span></div><div class="text-muted">' + escapeHtml(school)
                + '</div><p class="mb-0">' + escapeHtml(desc) + '</p></div>';
        });
        target.innerHTML = html || '<p class="text-muted">No education added yet.</p>';
    }

    // Skills from the chips, rendered as bars in the preview.
    function renderSkills() {
        var target = preview.querySelector('[data-bind="skills"]');
        if (!target) {
            return;
        }
        var chips = form.querySelectorAll('#skillChips .skill-chip');
        if (chips.length === 0) {
            target.innerHTML = '<p class="text-muted">No skills added yet.</p>';
            return;
        }
        var html = '';
        chips.forEach(function (chip) {
            var name = chip.getAttribute('data-skill');
            var levelInput = chip.querySelector('[name="skill_level[]"]');
            var level = levelInput ? parseInt(levelInput.value, 10) || 0 : 0;
            html += '<div class="resume-skill-bar"><div class="bar-label"><span>'
                + escapeHtml(name) + '</span><span>' + level
                + '%</span></div><div class="bar-track"><div class="bar-fill" style="width: '
                + level + '%"></div></div></div>';
        });
        target.innerHTML = html;
    }

    // Projects textarea, one project per line, rendered as a list.
    function renderProjects() {
        var target = preview.querySelector('[data-bind="projects"]');
        if (!target) {
            return;
        }
        var text = fieldValue('projects');
        var lines = text.split('\n').map(function (line) {
            return line.trim();
        }).filter(Boolean);
        if (lines.length === 0) {
            target.innerHTML = '<li class="text-muted">No projects added yet.</li>';
            return;
        }
        target.innerHTML = lines.map(function (line) {
            return '<li>' + escapeHtml(line) + '</li>';
        }).join('');
    }

    function renderAll() {
        renderSimple();
        renderExperience();
        renderEducation();
        renderSkills();
        renderProjects();
    }

    // Live updates on every keystroke in the form.
    form.addEventListener('input', renderAll);
    form.addEventListener('change', renderAll);

    // Template picker: one click switches the preview layout.
    var templatePicker = document.getElementById('templatePicker');
    var templateInput = document.getElementById('templateInput');
    if (templatePicker) {
        templatePicker.addEventListener('click', function (event) {
            var button = event.target.closest('[data-template]');
            if (!button) {
                return;
            }
            var template = button.getAttribute('data-template');
            templatePicker.querySelectorAll('.template-option').forEach(function (option) {
                option.classList.toggle('active', option === button);
            });
            preview.classList.remove('tpl-modern', 'tpl-classic', 'tpl-minimal');
            preview.classList.add('tpl-' + template);
            if (templateInput) {
                templateInput.value = template;
            }
        });
    }

    // Colour picker: one click switches the accent colour.
    var colorPicker = document.getElementById('colorPicker');
    var colorInput = document.getElementById('colorInput');
    if (colorPicker) {
        colorPicker.addEventListener('click', function (event) {
            var swatch = event.target.closest('[data-color]');
            if (!swatch) {
                return;
            }
            var color = swatch.getAttribute('data-color');
            colorPicker.querySelectorAll('.color-swatch').forEach(function (item) {
                item.classList.toggle('active', item === swatch);
            });
            preview.setAttribute('data-color', color);
            if (colorInput) {
                colorInput.value = color;
            }
        });
    }

    // Add an empty experience entry.
    var addExperience = document.getElementById('addExperience');
    var experienceList = document.getElementById('experienceList');
    if (addExperience && experienceList) {
        addExperience.addEventListener('click', function () {
            var note = document.getElementById('noExperienceNote');
            if (note) {
                note.remove();
            }
            var entry = document.createElement('div');
            entry.className = 'exp-entry border rounded p-3 mb-2';
            entry.innerHTML = '<div class="row g-2">'
                + '<div class="col-md-6"><label class="form-label">Job Title</label><input type="text" class="form-control" name="exp_title[]"></div>'
                + '<div class="col-md-6"><label class="form-label">Company</label><input type="text" class="form-control" name="exp_company[]"></div>'
                + '<div class="col-md-6"><label class="form-label">Start Date</label><input type="text" class="form-control" name="exp_start[]" placeholder="Jan 2024"></div>'
                + '<div class="col-md-6"><label class="form-label">End Date</label><input type="text" class="form-control" name="exp_end[]" placeholder="Present"></div>'
                + '<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="exp_desc[]" rows="2"></textarea></div>'
                + '</div><button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-entry"><i class="bi bi-trash"></i> Remove</button>';
            experienceList.appendChild(entry);
            renderExperience();
            entry.querySelector('input').focus();
        });
    }

    // Add an empty education entry.
    var addEducation = document.getElementById('addEducation');
    var educationList = document.getElementById('educationList');
    if (addEducation && educationList) {
        addEducation.addEventListener('click', function () {
            var entry = document.createElement('div');
            entry.className = 'edu-entry border rounded p-3 mb-2';
            entry.innerHTML = '<div class="row g-2">'
                + '<div class="col-md-6"><label class="form-label">Degree</label><input type="text" class="form-control" name="edu_degree[]"></div>'
                + '<div class="col-md-6"><label class="form-label">School</label><input type="text" class="form-control" name="edu_school[]"></div>'
                + '<div class="col-md-6"><label class="form-label">Start Date</label><input type="text" class="form-control" name="edu_start[]" placeholder="Sep 2024"></div>'
                + '<div class="col-md-6"><label class="form-label">End Date</label><input type="text" class="form-control" name="edu_end[]" placeholder="Sep 2028"></div>'
                + '<div class="col-12"><label class="form-label">Details</label><input type="text" class="form-control" name="edu_desc[]"></div>'
                + '</div><button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-entry"><i class="bi bi-trash"></i> Remove</button>';
            educationList.appendChild(entry);
            renderEducation();
            entry.querySelector('input').focus();
        });
    }

    // Remove any experience or education entry.
    form.addEventListener('click', function (event) {
        var removeButton = event.target.closest('.remove-entry');
        if (removeButton) {
            var entry = removeButton.closest('.exp-entry, .edu-entry');
            if (entry) {
                entry.remove();
                renderAll();
            }
        }
    });

    // Add a skill chip with a level.
    var addSkill = document.getElementById('addSkill');
    var skillChips = document.getElementById('skillChips');
    var newSkillName = document.getElementById('newSkillName');
    var newSkillLevel = document.getElementById('newSkillLevel');
    function addSkillChip() {
        if (!newSkillName || !skillChips) {
            return;
        }
        var name = newSkillName.value.trim();
        if (!name) {
            newSkillName.focus();
            return;
        }
        var level = newSkillLevel ? newSkillLevel.value : '50';
        var chip = document.createElement('span');
        chip.className = 'skill-chip';
        chip.setAttribute('data-skill', name);
        chip.innerHTML = escapeHtml(name) + ' <span class="skill-level">' + escapeHtml(level)
            + '%</span><button type="button" class="skill-remove" title="Remove skill">&times;</button>'
            + '<input type="hidden" name="skill_name[]" value="' + escapeHtml(name) + '">'
            + '<input type="hidden" name="skill_level[]" value="' + escapeHtml(level) + '">';
        skillChips.appendChild(chip);
        newSkillName.value = '';
        newSkillName.focus();
        renderSkills();
    }
    if (addSkill) {
        addSkill.addEventListener('click', addSkillChip);
    }
    if (newSkillName) {
        newSkillName.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                addSkillChip();
            }
        });
    }

    // Remove a skill chip.
    if (skillChips) {
        skillChips.addEventListener('click', function (event) {
            var removeButton = event.target.closest('.skill-remove');
            if (removeButton) {
                var chip = removeButton.closest('.skill-chip');
                if (chip) {
                    chip.remove();
                    renderSkills();
                }
            }
        });
    }

    // Initial render so the preview matches the loaded resume.
    renderAll();
})();
