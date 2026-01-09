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
    <title>Upload Resume - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .upload-container {
            min-height: 100vh;
            padding: var(--spacing-lg);
        }

        .upload-zone {
            border: 2px dashed var(--card-border);
            border-radius: var(--radius-lg);
            padding: var(--spacing-xl);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: var(--spacing-lg);
        }

        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: var(--accent-purple);
            background: rgba(102, 126, 234, 0.05);
        }

        .upload-icon {
            font-size: 4rem;
            margin-bottom: var(--spacing-md);
        }

        .file-preview {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
            padding: var(--spacing-md);
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            margin-top: var(--spacing-md);
        }

        .file-icon {
            font-size: 2rem;
        }

        .file-info {
            flex: 1;
            text-align: left;
        }

        .file-name {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .file-size {
            color: var(--text-secondary);
            font-size: 0.875rem;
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
    </style>
</head>

<body>
    <div class="upload-container">
        <div class="nav-bar fade-in">
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="upload.php" class="active">Upload Resume</a>
                <a href="history.php">History</a>
            </div>
            <div>
                <span style="margin-right: var(--spacing-md); color: var(--text-secondary);">
                    Welcome, <?php echo htmlspecialchars($userName); ?>
                </span>
                <a href="../../api/auth.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="container" style="max-width: 800px;">
            <div class="glass-card fade-in">
                <h1 class="text-gradient mb-3">Upload Your Resume</h1>
                <p class="text-secondary mb-4">Upload your resume and select a job role for AI-powered analysis</p>

                <div id="alert-container"></div>

                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="upload-zone" id="uploadZone">
                        <div class="upload-icon">📁</div>
                        <h3>Drag & Drop your resume here</h3>
                        <p class="text-secondary">or click to browse</p>
                        <p class="text-secondary" style="font-size: 0.875rem; margin-top: var(--spacing-sm);">
                            Supported formats: PDF, DOCX (Max 2MB)
                        </p>
                        <input type="file" id="resumeFile" name="resume" accept=".pdf,.docx" style="display: none;" required>
                    </div>

                    <div id="filePreview"></div>

                    <div class="form-group">
                        <label class="form-label" for="jobRole">Select Target Job Role</label>
                        <select id="jobRole" name="job_role" class="form-control" required>
                            <option value="">Choose a job role...</option>
                            <option value="frontend">Frontend Developer</option>
                            <option value="backend">Backend Developer</option>
                            <option value="fullstack">Full Stack Developer</option>
                            <option value="cybersecurity">Cybersecurity Specialist</option>
                            <option value="data_analyst">Data Analyst</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--spacing-md);">
                        Analyze Resume
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        const uploadZone = document.getElementById('uploadZone');
        const fileInput = document.getElementById('resumeFile');
        const filePreview = document.getElementById('filePreview');

        // Click to upload
        uploadZone.addEventListener('click', () => fileInput.click());

        // File selection handler
        AppUtils.handleFileUpload(fileInput, filePreview);

        // Drag and drop
        AppUtils.initDragDrop(uploadZone, fileInput);

        // Form submission
        document.getElementById('uploadForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);

            if (!fileInput.files[0]) {
                AppUtils.showAlert('Please select a file', 'error');
                return;
            }

            if (!formData.get('job_role')) {
                AppUtils.showAlert('Please select a job role', 'error');
                return;
            }

            AppUtils.showSpinner('Uploading and analyzing your resume...');

            try {
                const response = await fetch('../../api/resume.php?action=upload', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();
                AppUtils.hideSpinner();

                if (result.success) {
                    AppUtils.showAlert(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = `analysis.php?id=${result.resume_id}`;
                    }, 1500);
                } else {
                    AppUtils.showAlert(result.message, 'error');
                }
            } catch (error) {
                AppUtils.hideSpinner();
                AppUtils.showAlert('An error occurred. Please try again.', 'error');
            }
        });
    </script>
</body>

</html>