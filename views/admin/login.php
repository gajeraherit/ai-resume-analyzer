<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AI Resume Analyzer</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-md);
        }

        .auth-card {
            max-width: 450px;
            width: 100%;
        }

        .auth-header {
            text-align: center;
            margin-bottom: var(--spacing-lg);
        }

        .auth-header h1 {
            font-size: 2rem;
            margin-bottom: var(--spacing-xs);
        }

        .auth-header p {
            color: var(--text-secondary);
        }

        .admin-badge {
            display: inline-block;
            padding: 4px 12px;
            background: var(--secondary-gradient);
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: var(--spacing-md);
        }

        .auth-footer {
            text-align: center;
            margin-top: var(--spacing-md);
            color: var(--text-secondary);
        }

        .auth-footer a {
            color: var(--accent-purple);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="glass-card auth-card fade-in">
            <div class="auth-header">
                <div class="admin-badge">🔐 Admin Access</div>
                <h1 class="text-gradient">Admin Login</h1>
                <p>Manage users and monitor analytics</p>
            </div>

            <div id="alert-container"></div>

            <form id="adminLoginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="admin" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-secondary" style="width: 100%; margin-top: var(--spacing-md);">
                    Login as Admin
                </button>
            </form>

            <div class="auth-footer">
                <a href="../login.php">← Back to User Login</a>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = {
                username: formData.get('username'),
                password: formData.get('password')
            };

            AppUtils.showSpinner('Logging in...');

            try {
                const response = await fetch('../../api/admin.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                AppUtils.hideSpinner();

                if (result.success) {
                    AppUtils.showAlert(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1000);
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