<?php

/**
 * Authentication Controller
 * Handles user registration, login, and session management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../utils/Validator.php';

class AuthController
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->initSession();
    }

    private function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();

            // Check session timeout
            if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
                $this->logout();
            }
            $_SESSION['last_activity'] = time();
        }
    }

    public function register($name, $email, $password)
    {
        // Validate inputs
        if (!Validator::validateName($name)) {
            return ['success' => false, 'message' => 'Invalid name. Use only letters and spaces (min 2 characters).'];
        }

        if (!Validator::validateEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email address.'];
        }

        if (!Validator::validatePassword($password)) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
        }

        // Check if email already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already registered.'];
        }

        // Hash password
        $hashedPassword = password_hash($password, HASH_ALGO, ['cost' => HASH_COST]);

        // Insert user
        try {
            $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([
                Validator::sanitizeString($name),
                $email,
                $hashedPassword
            ]);

            return ['success' => true, 'message' => 'Registration successful! Please login.'];
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }

    public function login($email, $password)
    {
        if (!Validator::validateEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email address.'];
        }

        try {
            $stmt = $this->db->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user) {
                return ['success' => false, 'message' => 'Invalid email or password.'];
            }

            if ($user['status'] === 'blocked') {
                return ['success' => false, 'message' => 'Your account has been blocked. Contact admin.'];
            }

            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Invalid email or password.'];
            }

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;

            return ['success' => true, 'message' => 'Login successful!', 'redirect' => 'user/dashboard.php'];
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed. Please try again.'];
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'views/login.php');
        exit;
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_URL . 'views/login.php');
            exit;
        }
    }

    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function getUserName()
    {
        return $_SESSION['user_name'] ?? null;
    }
}
