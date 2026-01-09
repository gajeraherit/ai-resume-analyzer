<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

$auth = new AuthController();
$auth->requireLogin();

$userName = $auth->getUserName();
$resumeId = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis Results - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .analysis-container {
            min-height: 100vh;
            padding: var(--spacing-lg);
        }

        .score-card {
            text-align: center;
            padding: var(--spacing-xl);
            margin-bottom: var(--spacing-lg);
        }

        .score-circle {
            width: 200px;
            height: 200px;
            margin: 0 auto var(--spacing-md);
            position: relative;
        }

        .score-value {
            font-size: 4rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: var(--spacing-sm);
            margin-top: var(--spacing-md);
        }

        .skill-badge {
            padding: 8px 16px;
            background: rgba(102, 126, 234, 0.2);
            border: 1px solid rgba(102, 126, 234, 0.4);
            border-radius: 20px;
            text-align: center;
            font-size: 0.875rem;
        }

        .missing-skill-badge {
            padding: 8px 16px;
            background: rgba(245, 87, 108, 0.2);
            border: 1px solid rgba(245, 87, 108, 0.4);
            border-radius: 20px;
            text-align: center;
            font-size: 0.875rem;
        }

        .suggestion-item {
            padding: var(--spacing-md);
            background: rgba(255, 255, 255, 0.03);
            border-left: 3px solid var(--accent-purple);
            border-radius: var(--radius-sm);
            margin-bottom: var(--spacing-sm);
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

        .nav-links a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>
    <div class="analysis-container">
        <div class="nav-bar fade-in">
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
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

        <div class="container">
            <h1 class="text-gradient mb-3 fade-in">Analysis Results</h1>

            <div class="glass-card score-card fade-in stagger-1">
                <h2 class="mb-3">ATS Score</h2>
                <div class="score-circle">
                    <canvas id="scoreChart"></canvas>
                </div>
                <div class="score-value" id="scoreValue">0</div>
                <p class="text-secondary">Out of 100</p>
            </div>

            <div class="glass-card fade-in stagger-2">
                <h2 class="mb-3">✅ Extracted Skills</h2>
                <div class="skills-grid" id="extractedSkills">
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>

            <div class="glass-card fade-in stagger-3" style="margin-top: var(--spacing-lg);">
                <h2 class="mb-3">⚠️ Missing Skills</h2>
                <div class="skills-grid" id="missingSkills">
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>

            <div class="glass-card fade-in stagger-4" style="margin-top: var(--spacing-lg);">
                <h2 class="mb-3">💡 Improvement Suggestions</h2>
                <div id="suggestions">
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>

            <div class="glass-card fade-in stagger-5" style="margin-top: var(--spacing-lg);">
                <h2 class="mb-3">📝 AI Summary</h2>
                <p id="summary" class="text-secondary">Loading...</p>
            </div>

            <div class="text-center" style="margin-top: var(--spacing-lg);">
                <a href="history.php" class="btn btn-secondary">View All Analyses</a>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        const resumeId = <?php echo intval($resumeId); ?>;

        async function loadAnalysis() {
            try {
                const response = await fetch(`../../api/resume.php?action=analysis&id=${resumeId}`);
                const result = await response.json();

                if (!result.success) {
                    AppUtils.showAlert('Analysis not found', 'error');
                    setTimeout(() => window.location.href = 'dashboard.php', 2000);
                    return;
                }

                const data = result.data;
                const feedback = data.ai_feedback;

                // Display ATS Score
                document.getElementById('scoreValue').textContent = feedback.ats_score;
                AppUtils.animateCounter(document.getElementById('scoreValue'), feedback.ats_score);

                // Create score chart
                const ctx = document.getElementById('scoreChart');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        datasets: [{
                            data: [feedback.ats_score, 100 - feedback.ats_score],
                            backgroundColor: [
                                'rgba(102, 126, 234, 0.8)',
                                'rgba(255, 255, 255, 0.1)'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        cutout: '70%',
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                enabled: false
                            }
                        }
                    }
                });

                // Display extracted skills
                const extractedSkillsDiv = document.getElementById('extractedSkills');
                extractedSkillsDiv.innerHTML = feedback.extracted_skills.map(skill =>
                    `<div class="skill-badge fade-in">${skill}</div>`
                ).join('');

                // Display missing skills
                const missingSkillsDiv = document.getElementById('missingSkills');
                if (feedback.missing_skills.length > 0) {
                    missingSkillsDiv.innerHTML = feedback.missing_skills.map(skill =>
                        `<div class="missing-skill-badge fade-in">${skill}</div>`
                    ).join('');
                } else {
                    missingSkillsDiv.innerHTML = '<p class="text-secondary">Great! No critical skills missing.</p>';
                }

                // Display suggestions
                const suggestionsDiv = document.getElementById('suggestions');
                suggestionsDiv.innerHTML = feedback.improvement_suggestions.map((suggestion, index) =>
                    `<div class="suggestion-item fade-in stagger-${index + 1}">
                        <strong>${index + 1}.</strong> ${suggestion}
                    </div>`
                ).join('');

                // Display summary
                document.getElementById('summary').textContent = feedback.summary;

            } catch (error) {
                console.error('Error loading analysis:', error);
                AppUtils.showAlert('Failed to load analysis', 'error');
            }
        }

        loadAnalysis();
    </script>
</body>

</html>