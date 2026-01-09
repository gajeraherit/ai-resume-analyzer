<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../controllers/AdminAuthController.php';

$adminAuth = new AdminAuthController();
$adminAuth->requireLogin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resumes - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .admin-container {
            min-height: 100vh;
            padding: var(--spacing-lg);
        }

        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
            padding: var(--spacing-md);
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-md);
            border: 1px solid var(--card-border);
        }

        .admin-badge {
            display: inline-block;
            padding: 4px 12px;
            background: var(--secondary-gradient);
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .resumes-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
        }

        .resumes-table th {
            text-align: left;
            padding: var(--spacing-md);
            border-bottom: 2px solid var(--card-border);
            color: var(--text-secondary);
            font-weight: 600;
        }

        .resumes-table td {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--card-border);
        }

        .resumes-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .score-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .score-high {
            background: rgba(79, 172, 254, 0.2);
            color: #4facfe;
        }

        .score-medium {
            background: rgba(255, 154, 60, 0.2);
            color: #ff9a3c;
        }

        .score-low {
            background: rgba(245, 87, 108, 0.2);
            color: #f5576c;
        }

        .nav-links {
            display: flex;
            gap: var(--spacing-md);
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            transition: all 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.1);
        }

        .search-bar {
            margin-bottom: var(--spacing-md);
            display: flex;
            gap: var(--spacing-sm);
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <div class="admin-nav fade-in">
            <div class="nav-links">
                <span class="admin-badge">👑 Admin Panel</span>
                <a href="dashboard.php">Dashboard</a>
                <a href="manage-users.php">Users</a>
                <a href="manage-resumes.php" class="active">Resumes</a>
            </div>
            <div>
                <a href="../../api/admin.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="container">
            <h1 class="text-gradient mb-3 fade-in">Manage Resumes</h1>
            <p class="text-secondary mb-4 fade-in stagger-1">View and manage all uploaded resumes</p>

            <div class="glass-card fade-in stagger-2">
                <div class="search-bar">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by user or file name..." style="flex: 1;">
                    <select id="jobRoleFilter" class="form-control" style="width: 200px;">
                        <option value="">All Job Roles</option>
                        <option value="frontend">Frontend Developer</option>
                        <option value="backend">Backend Developer</option>
                        <option value="fullstack">Full Stack Developer</option>
                        <option value="cybersecurity">Cybersecurity</option>
                        <option value="data_analyst">Data Analyst</option>
                    </select>
                </div>

                <div id="resumesContent">
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        async function loadResumes(search = '', jobRole = '') {
            try {
                const url = `../../api/admin.php?action=resumes&search=${encodeURIComponent(search)}&job_role=${jobRole}`;
                const response = await fetch(url);
                const result = await response.json();

                const contentDiv = document.getElementById('resumesContent');

                if (!result.success || result.data.length === 0) {
                    contentDiv.innerHTML = '<p class="text-secondary">No resumes found</p>';
                    return;
                }

                const resumes = result.data;

                let tableHTML = `
                    <table class="resumes-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>File Name</th>
                                <th>Job Role</th>
                                <th>ATS Score</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                resumes.forEach(resume => {
                    const score = resume.ats_score || 0;
                    const scoreClass = score >= 70 ? 'score-high' : score >= 40 ? 'score-medium' : 'score-low';
                    const date = new Date(resume.created_at).toLocaleDateString();
                    const jobRole = resume.job_role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());

                    tableHTML += `
                        <tr>
                            <td>${resume.user_name}<br><small style="color: var(--text-secondary);">${resume.email}</small></td>
                            <td>${resume.original_name}</td>
                            <td>${jobRole}</td>
                            <td><span class="score-badge ${scoreClass}">${score}</span></td>
                            <td>${date}</td>
                            <td>
                                <button class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.875rem;" onclick="deleteResume(${resume.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });

                tableHTML += `</tbody></table>`;
                contentDiv.innerHTML = tableHTML;

            } catch (error) {
                console.error('Error loading resumes:', error);
                AppUtils.showAlert('Failed to load resumes', 'error');
            }
        }

        async function deleteResume(resumeId) {
            if (!confirm('Are you sure you want to delete this resume?')) return;

            AppUtils.showSpinner('Deleting resume...');

            try {
                const response = await fetch('../../api/admin.php?action=delete-resume', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        resume_id: resumeId
                    })
                });

                const result = await response.json();
                AppUtils.hideSpinner();

                if (result.success) {
                    AppUtils.showAlert(result.message, 'success');
                    loadResumes();
                } else {
                    AppUtils.showAlert(result.message, 'error');
                }
            } catch (error) {
                AppUtils.hideSpinner();
                AppUtils.showAlert('Failed to delete resume', 'error');
            }
        }

        // Search and filter
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const search = e.target.value;
            const jobRole = document.getElementById('jobRoleFilter').value;
            loadResumes(search, jobRole);
        });

        document.getElementById('jobRoleFilter').addEventListener('change', (e) => {
            const search = document.getElementById('searchInput').value;
            const jobRole = e.target.value;
            loadResumes(search, jobRole);
        });

        loadResumes();
    </script>
</body>

</html>