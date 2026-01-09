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
    <title>Admin Dashboard - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }

        .stat-card {
            padding: var(--spacing-lg);
            text-align: center;
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: var(--spacing-xs);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-top: var(--spacing-md);
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
        }

        .recent-table th {
            text-align: left;
            padding: var(--spacing-md);
            border-bottom: 2px solid var(--card-border);
            color: var(--text-secondary);
            font-weight: 600;
        }

        .recent-table td {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--card-border);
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
    </style>
</head>

<body>
    <div class="admin-container">
        <div class="admin-nav fade-in">
            <div class="nav-links">
                <span class="admin-badge">👑 Admin Panel</span>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="manage-users.php">Users</a>
                <a href="manage-resumes.php">Resumes</a>
            </div>
            <div>
                <a href="../../api/admin.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="container">
            <h1 class="text-gradient mb-3 fade-in">Admin Dashboard</h1>
            <p class="text-secondary mb-4 fade-in stagger-1">Monitor platform analytics and manage users</p>

            <div class="stats-grid" id="statsGrid">
                <div class="glass-card stat-card hover-lift fade-in stagger-2">
                    <div class="stat-value counter" data-target="0" id="totalUsers">0</div>
                    <div class="stat-label">Total Users</div>
                </div>

                <div class="glass-card stat-card hover-lift fade-in stagger-3">
                    <div class="stat-value counter" data-target="0" id="activeUsers">0</div>
                    <div class="stat-label">Active Users</div>
                </div>

                <div class="glass-card stat-card hover-lift fade-in stagger-4">
                    <div class="stat-value counter" data-target="0" id="totalResumes">0</div>
                    <div class="stat-label">Total Resumes</div>
                </div>

                <div class="glass-card stat-card hover-lift fade-in stagger-5">
                    <div class="stat-value counter" data-target="0" id="avgScore">0</div>
                    <div class="stat-label">Avg ATS Score</div>
                </div>
            </div>

            <div class="glass-card fade-in stagger-6">
                <h2 class="mb-3">📊 Job Role Analytics</h2>
                <div class="chart-container">
                    <canvas id="jobRoleChart"></canvas>
                </div>
            </div>

            <div class="glass-card fade-in stagger-7" style="margin-top: var(--spacing-lg);">
                <h2 class="mb-3">📈 Upload Trends (Last 7 Days)</h2>
                <div class="chart-container">
                    <canvas id="uploadTrendChart"></canvas>
                </div>
            </div>

            <div class="glass-card fade-in stagger-8" style="margin-top: var(--spacing-lg);">
                <h2 class="mb-3">🕒 Recent Uploads</h2>
                <div id="recentUploads">
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        async function loadDashboardStats() {
            try {
                const response = await fetch('../../api/admin.php?action=stats');
                const result = await response.json();

                if (!result.success) {
                    AppUtils.showAlert('Failed to load statistics', 'error');
                    return;
                }

                const stats = result.data;

                // Update stat cards
                document.getElementById('totalUsers').setAttribute('data-target', stats.total_users);
                document.getElementById('activeUsers').setAttribute('data-target', stats.active_users);
                document.getElementById('totalResumes').setAttribute('data-target', stats.total_resumes);
                document.getElementById('avgScore').setAttribute('data-target', Math.round(stats.avg_ats_score));

                // Animate counters
                document.querySelectorAll('.counter').forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    AppUtils.animateCounter(counter, target);
                });

                // Job Role Chart
                if (stats.top_job_roles && stats.top_job_roles.length > 0) {
                    const jobRoleLabels = stats.top_job_roles.map(item =>
                        item.job_role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
                    );
                    const jobRoleData = stats.top_job_roles.map(item => item.count);

                    new Chart(document.getElementById('jobRoleChart'), {
                        type: 'bar',
                        data: {
                            labels: jobRoleLabels,
                            datasets: [{
                                label: 'Number of Resumes',
                                data: jobRoleData,
                                backgroundColor: 'rgba(102, 126, 234, 0.6)',
                                borderColor: 'rgba(102, 126, 234, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    labels: {
                                        color: '#b8b8d1'
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: '#b8b8d1'
                                    },
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.1)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: '#b8b8d1'
                                    },
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.1)'
                                    }
                                }
                            }
                        }
                    });
                }

                // Upload Trend Chart
                if (stats.uploads_per_day && stats.uploads_per_day.length > 0) {
                    const trendLabels = stats.uploads_per_day.map(item =>
                        new Date(item.date).toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric'
                        })
                    );
                    const trendData = stats.uploads_per_day.map(item => item.count);

                    new Chart(document.getElementById('uploadTrendChart'), {
                        type: 'line',
                        data: {
                            labels: trendLabels,
                            datasets: [{
                                label: 'Uploads',
                                data: trendData,
                                borderColor: 'rgba(245, 87, 108, 1)',
                                backgroundColor: 'rgba(245, 87, 108, 0.1)',
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    labels: {
                                        color: '#b8b8d1'
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: '#b8b8d1'
                                    },
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.1)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: '#b8b8d1'
                                    },
                                    grid: {
                                        color: 'rgba(255, 255, 255, 0.1)'
                                    }
                                }
                            }
                        }
                    });
                }

                // Recent Uploads Table
                const recentDiv = document.getElementById('recentUploads');
                if (stats.recent_uploads && stats.recent_uploads.length > 0) {
                    let tableHTML = `
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>File Name</th>
                                    <th>Job Role</th>
                                    <th>ATS Score</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    stats.recent_uploads.forEach(item => {
                        const date = new Date(item.created_at).toLocaleDateString();
                        const jobRole = item.job_role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());

                        tableHTML += `
                            <tr>
                                <td>${item.user_name}</td>
                                <td>${item.original_name}</td>
                                <td>${jobRole}</td>
                                <td>${item.ats_score || 'N/A'}</td>
                                <td>${date}</td>
                            </tr>
                        `;
                    });

                    tableHTML += `</tbody></table>`;
                    recentDiv.innerHTML = tableHTML;
                } else {
                    recentDiv.innerHTML = '<p class="text-secondary">No recent uploads</p>';
                }

            } catch (error) {
                console.error('Error loading stats:', error);
                AppUtils.showAlert('Failed to load dashboard data', 'error');
            }
        }

        loadDashboardStats();
    </script>
</body>

</html>