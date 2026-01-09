<?php

/**
 * Resume API Endpoint
 * Handles resume upload, analysis, and history
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ResumeController.php';

$auth = new AuthController();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $auth->getUserId();
$resumeController = new ResumeController($userId);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'upload':
        if (!isset($_FILES['resume']) || !isset($_POST['job_role'])) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            break;
        }

        $result = $resumeController->uploadResume($_FILES['resume'], $_POST['job_role']);
        echo json_encode($result);
        break;

    case 'history':
        $history = $resumeController->getHistory();
        echo json_encode(['success' => true, 'data' => $history]);
        break;

    case 'analysis':
        $resumeId = $_GET['id'] ?? 0;
        $analysis = $resumeController->getAnalysis($resumeId);

        if ($analysis) {
            echo json_encode(['success' => true, 'data' => $analysis]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Analysis not found']);
        }
        break;

    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        $resumeId = $data['id'] ?? 0;
        $result = $resumeController->deleteResume($resumeId);
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
