<?php

/**
 * Admin Authentication Controller
 * Handles admin login, session management, and authorization
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class AdminAuthController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();

        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }
    }

    /**
     * Admin login
     */
    public function login($username, $password)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM admin_users WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if (!$admin) {
                return ['success' => false, 'message' => 'Invalid username or password.'];
            }

            // Verify password
            if (!password_verify($password, $admin['password'])) {
                return ['success' => false, 'message' => 'Invalid username or password.'];
            }

            // Set session variables
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_logged_in'] = true;

            return ['success' => true, 'message' => 'Login successful!'];
        } catch (PDOException $e) {
            error_log("Admin login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed. Please try again.'];
        }
    }

    /**
     * Check if admin is logged in
     */
    public function isLoggedIn()
    {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    /**
     * Require admin login (redirect if not logged in)
     */
    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Get admin username
     */
    public function getAdminUsername()
    {
        return $_SESSION['admin_username'] ?? 'Admin';
    }

    /**
     * Logout admin
     */
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE_URL . 'views/admin/login.php');
        exit;
    }
}
