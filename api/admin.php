<?php

/**
 * Admin API Endpoint
 * Handles admin dashboard and management operations
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AdminAuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$adminAuth = new AdminAuthController();
$action = $_GET['action'] ?? '';

// Handle login action (doesn't require authentication)
if ($action === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $result = $adminAuth->login($data['username'] ?? '', $data['password'] ?? '');
    echo json_encode($result);
    exit;
}

// Check if admin is logged in for all other actions
if (!$adminAuth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$adminController = new AdminController();

switch ($action) {
    case 'stats':
        $stats = $adminController->getDashboardStats();
        echo json_encode(['success' => true, 'data' => $stats]);
        break;

    case 'users':
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $users = $adminController->getAllUsers($search, $status);
        echo json_encode(['success' => true, 'data' => $users]);
        break;

    case 'toggle-user':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $adminController->toggleUserStatus($data['user_id'] ?? 0);
        echo json_encode($result);
        break;

    case 'delete-user':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $adminController->deleteUser($data['user_id'] ?? 0);
        echo json_encode($result);
        break;

    case 'resumes':
        $search = $_GET['search'] ?? '';
        $jobRole = $_GET['job_role'] ?? '';
        $resumes = $adminController->getAllResumes($search, $jobRole);
        echo json_encode(['success' => true, 'data' => $resumes]);
        break;

    case 'delete-resume':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $adminController->deleteResume($data['resume_id'] ?? 0);
        echo json_encode($result);
        break;

    case 'logout':
        $adminAuth->logout();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
