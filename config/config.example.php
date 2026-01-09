<?php

/**
 * Configuration File
 * IMPORTANT: Add your Google Gemini API key below
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_resume_analyzer');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP has no password

// Google Gemini API Configuration
// Get your API key from: https://makersuite.google.com/app/apikey
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE'); // ADD YOUR API KEY HERE
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp:generateContent');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/resumes/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB in bytes
define('ALLOWED_EXTENSIONS', ['pdf', 'docx']);

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'AI_RESUME_ANALYZER');

// Application Configuration
define('APP_NAME', 'AI Resume Analyzer');
define('BASE_URL', 'http://localhost/AI%20Resume%20Analyzer/');

// Security
define('HASH_ALGO', PASSWORD_DEFAULT);
define('HASH_COST', 10);

// Job Roles
define('JOB_ROLES', [
    'frontend' => 'Frontend Developer',
    'backend' => 'Backend Developer',
    'fullstack' => 'Full Stack Developer',
    'cybersecurity' => 'Cybersecurity Specialist',
    'data_analyst' => 'Data Analyst'
]);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');
