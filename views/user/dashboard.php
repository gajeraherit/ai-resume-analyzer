<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
$auth->requireLogin();

$userName = $auth->getUserName();
$userId = $auth->getUserId();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            min-height: 100vh;
            padding: var(--spacing-lg);
        }

        .dashboard-header {
            margin-bottom: var(--spacing-xl);
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: var(--spacing-xs);
        }

        .dashboard-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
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

        .action-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-md);
        }

        .action-card {
            padding: var(--spacing-xl);
            text-align: center;
            cursor: pointer;
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: var(--spacing-md);
        }

        .action-card h3 {
            margin-bottom: var(--spacing-sm);
        }

        .action-card p {
            color: var(--text-secondary);
            margin-bottom: var(--spacing-md);
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="nav-bar fade-in">
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="upload.php">Upload Resume</a>
                <a href="history.php">History</a>
            </div>
            <div>
                <span style="margin-right: var(--spacing-md); color: var(--text-secondary);">
                    Welcome, <?php echo htmlspecialchars($userName); ?>
                </span>
                <a href="../../api/auth.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="dashboard-header fade-in stagger-1">
            <h1 class="text-gradient">Dashboard</h1>
            <p>Analyze your resume and improve your chances</p>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="glass-card stat-card hover-lift fade-in stagger-2">
                <div class="stat-value counter" data-target="0" id="totalUploads">0</div>
                <div class="stat-label">Total Uploads</div>
            </div>

            <div class="glass-card stat-card hover-lift fade-in stagger-3">
                <div class="stat-value counter" data-target="0" id="avgScore">0</div>
                <div class="stat-label">Average ATS Score</div>
            </div>
        </div>

        <div class="action-cards">
            <div class="glass-card action-card hover-lift fade-in stagger-4" onclick="window.location.href='upload.php'">
                <div class="action-icon">📄</div>
                <h3>Upload New Resume</h3>
                <p>Upload your resume and get instant AI-powered analysis</p>
                <a href="upload.php" class="btn btn-primary">Upload Now</a>
            </div>

            <div class="glass-card action-card hover-lift fade-in stagger-5" onclick="window.location.href='history.php'">
                <div class="action-icon">📊</div>
                <h3>View History</h3>
                <p>Check your previous resume analyses and track improvements</p>
                <a href="history.php" class="btn btn-secondary">View History</a>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        // Load user stats
        async function loadStats() {
            try {
                const response = await fetch('../../api/resume.php?action=history');
                const result = await response.json();

                if (result.success) {
                    const history = result.data;
                    document.getElementById('totalUploads').setAttribute('data-target', history.length);

                    if (history.length > 0) {
                        const avgScore = history.reduce((sum, item) => sum + (item.ats_score || 0), 0) / history.length;
                        document.getElementById('avgScore').setAttribute('data-target', Math.round(avgScore));
                    }

                    // Animate counters
                    document.querySelectorAll('.counter').forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        AppUtils.animateCounter(counter, target);
                    });
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        loadStats();
    </script>
</body>

</html>