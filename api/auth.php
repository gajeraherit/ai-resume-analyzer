<?php

/**
 * Authentication API Endpoint
 * Handles user registration and login requests
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$action = $_GET['action'] ?? '';
$auth = new AuthController();

switch ($action) {
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $auth->register(
            $data['name'] ?? '',
            $data['email'] ?? '',
            $data['password'] ?? ''
        );
        echo json_encode($result);
        break;

    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $auth->login(
            $data['email'] ?? '',
            $data['password'] ?? ''
        );
        echo json_encode($result);
        break;

    case 'logout':
        $result = $auth->logout();
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
