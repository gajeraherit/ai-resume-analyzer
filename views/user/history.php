<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
$auth->requireLogin();

$userName = $auth->getUserName();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis History - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .history-container {
            min-height: 100vh;
            padding: var(--spacing-lg);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
        }

        .history-table th {
            text-align: left;
            padding: var(--spacing-md);
            border-bottom: 2px solid var(--card-border);
            color: var(--text-secondary);
            font-weight: 600;
        }

        .history-table td {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--card-border);
        }

        .history-table tr {
            transition: background 0.3s ease;
        }

        .history-table tbody tr:hover {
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

        .nav-bar {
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

        .empty-state {
            text-align: center;
            padding: var(--spacing-xl);
            color: var(--text-secondary);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: var(--spacing-md);
        }
    </style>
</head>

<body>
    <div class="history-container">
        <div class="nav-bar fade-in">
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="upload.php">Upload Resume</a>
                <a href="history.php" class="active">History</a>
            </div>
            <div>
                <span style="margin-right: var(--spacing-md); color: var(--text-secondary);">
                    Welcome, <?php echo htmlspecialchars($userName); ?>
                </span>
                <a href="../../api/auth.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="container">
            <h1 class="text-gradient mb-3 fade-in">Analysis History</h1>
            <p class="text-secondary mb-4 fade-in stagger-1">View all your previous resume analyses</p>

            <div class="glass-card fade-in stagger-2">
                <div id="historyContent">
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        async function loadHistory() {
            try {
                const response = await fetch('../../api/resume.php?action=history');
                const result = await response.json();

                const contentDiv = document.getElementById('historyContent');

                if (!result.success || result.data.length === 0) {
                    contentDiv.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <h3>No analyses yet</h3>
                            <p>Upload your first resume to get started!</p>
                            <a href="upload.php" class="btn btn-primary" style="margin-top: var(--spacing-md);">Upload Resume</a>
                        </div>
                    `;
                    return;
                }

                const history = result.data;

                let tableHTML = `
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Job Role</th>
                                <th>ATS Score</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                history.forEach(item => {
                    const score = item.ats_score || 0;
                    const scoreClass = score >= 70 ? 'score-high' : score >= 40 ? 'score-medium' : 'score-low';
                    const date = new Date(item.created_at).toLocaleDateString();
                    const jobRole = item.job_role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());

                    tableHTML += `
                        <tr class="fade-in">
                            <td>${item.original_name}</td>
                            <td>${jobRole}</td>
                            <td><span class="score-badge ${scoreClass}">${score}</span></td>
                            <td>${date}</td>
                            <td>
                                <a href="analysis.php?id=${item.id}" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.875rem;">View</a>
                            </td>
                        </tr>
                    `;
                });

                tableHTML += `
                        </tbody>
                    </table>
                `;

                contentDiv.innerHTML = tableHTML;

            } catch (error) {
                console.error('Error loading history:', error);
                AppUtils.showAlert('Failed to load history', 'error');
            }
        }

        loadHistory();
    </script>
</body>

</html>