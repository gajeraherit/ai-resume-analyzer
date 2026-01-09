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
    <title>Manage Users - AI Resume Analyzer</title>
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

        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
        }

        .users-table th {
            text-align: left;
            padding: var(--spacing-md);
            border-bottom: 2px solid var(--card-border);
            color: var(--text-secondary);
            font-weight: 600;
        }

        .users-table td {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--card-border);
        }

        .users-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-active {
            background: rgba(79, 172, 254, 0.2);
            color: #4facfe;
        }

        .status-blocked {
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
                <a href="manage-users.php" class="active">Users</a>
                <a href="manage-resumes.php">Resumes</a>
            </div>
            <div>
                <a href="../../api/admin.php?action=logout" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
            </div>
        </div>

        <div class="container">
            <h1 class="text-gradient mb-3 fade-in">Manage Users</h1>
            <p class="text-secondary mb-4 fade-in stagger-1">View and manage all registered users</p>

            <div class="glass-card fade-in stagger-2">
                <div class="search-bar">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email..." style="flex: 1;">
                    <select id="statusFilter" class="form-control" style="width: 200px;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>

                <div id="usersContent">
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script>
        let usersData = [];

        async function loadUsers(search = '', status = '') {
            try {
                const url = `../../api/admin.php?action=users&search=${encodeURIComponent(search)}&status=${status}`;
                const response = await fetch(url);
                const result = await response.json();

                const contentDiv = document.getElementById('usersContent');

                if (!result.success || result.data.length === 0) {
                    contentDiv.innerHTML = '<p class="text-secondary">No users found</p>';
                    return;
                }

                usersData = result.data;

                let tableHTML = `
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                usersData.forEach(user => {
                    const date = new Date(user.created_at).toLocaleDateString();
                    const statusClass = user.status === 'active' ? 'status-active' : 'status-blocked';
                    const toggleText = user.status === 'active' ? 'Block' : 'Unblock';

                    tableHTML += `
                        <tr>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td><span class="status-badge ${statusClass}">${user.status}</span></td>
                            <td>${date}</td>
                            <td>
                                <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.875rem; margin-right: 8px;" onclick="toggleUserStatus(${user.id})">${toggleText}</button>
                                <button class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.875rem;" onclick="deleteUser(${user.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });

                tableHTML += `</tbody></table>`;
                contentDiv.innerHTML = tableHTML;

            } catch (error) {
                console.error('Error loading users:', error);
                AppUtils.showAlert('Failed to load users', 'error');
            }
        }

        async function toggleUserStatus(userId) {
            if (!confirm('Are you sure you want to change this user\'s status?')) return;

            AppUtils.showSpinner('Updating user status...');

            try {
                const response = await fetch('../../api/admin.php?action=toggle-user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        user_id: userId
                    })
                });

                const result = await response.json();
                AppUtils.hideSpinner();

                if (result.success) {
                    AppUtils.showAlert(result.message, 'success');
                    loadUsers();
                } else {
                    AppUtils.showAlert(result.message, 'error');
                }
            } catch (error) {
                AppUtils.hideSpinner();
                AppUtils.showAlert('Failed to update user status', 'error');
            }
        }

        async function deleteUser(userId) {
            if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) return;

            AppUtils.showSpinner('Deleting user...');

            try {
                const response = await fetch('../../api/admin.php?action=delete-user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        user_id: userId
                    })
                });

                const result = await response.json();
                AppUtils.hideSpinner();

                if (result.success) {
                    AppUtils.showAlert(result.message, 'success');
                    loadUsers();
                } else {
                    AppUtils.showAlert(result.message, 'error');
                }
            } catch (error) {
                AppUtils.hideSpinner();
                AppUtils.showAlert('Failed to delete user', 'error');
            }
        }

        // Search and filter
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const search = e.target.value;
            const status = document.getElementById('statusFilter').value;
            loadUsers(search, status);
        });

        document.getElementById('statusFilter').addEventListener('change', (e) => {
            const search = document.getElementById('searchInput').value;
            const status = e.target.value;
            loadUsers(search, status);
        });

        loadUsers();
    </script>
</body>

</html>