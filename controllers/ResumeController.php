<?php

/**
 * Resume Controller
 * Handles resume upload, analysis, and history
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../services/ResumeParser.php';
require_once __DIR__ . '/../services/AIAnalyzer.php';

class ResumeController
{

    private $db;
    private $userId;

    public function __construct($userId)
    {
        $this->db = Database::getInstance()->getConnection();
        $this->userId = $userId;
        $this->ensureUploadDirectory();
    }

    private function ensureUploadDirectory()
    {
        if (!file_exists(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
    }

    public function uploadResume($file, $jobRole)
    {
        // Validate job role
        if (!Validator::validateJobRole($jobRole)) {
            return ['success' => false, 'message' => 'Invalid job role selected.'];
        }

        // Validate file
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['success' => false, 'message' => 'No file uploaded.'];
        }

        if (!Validator::validateFileSize($file['size'], MAX_FILE_SIZE)) {
            return ['success' => false, 'message' => 'File size exceeds 2MB limit.'];
        }

        if (!Validator::validateFileExtension($file['name'], ALLOWED_EXTENSIONS)) {
            return ['success' => false, 'message' => 'Only PDF and DOCX files are allowed.'];
        }

        // Generate secure filename
        $secureFilename = Validator::generateSecureFilename($file['name']);
        $filePath = UPLOAD_DIR . $secureFilename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            return ['success' => false, 'message' => 'Failed to save file.'];
        }

        // Extract text from resume
        $resumeText = ResumeParser::extractText($filePath);

        if (!$resumeText) {
            unlink($filePath); // Delete file if parsing failed
            return ['success' => false, 'message' => 'Failed to parse resume. Please ensure the file is readable.'];
        }

        // Analyze with AI
        $aiAnalyzer = new AIAnalyzer();
        $analysis = $aiAnalyzer->analyzeResume($resumeText, $jobRole);

        // Save to database
        try {
            $stmt = $this->db->prepare("
                INSERT INTO resumes (user_id, file_path, original_name, job_role, ats_score, ai_feedback) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $this->userId,
                $secureFilename,
                $file['name'],
                $jobRole,
                $analysis['ats_score'],
                json_encode($analysis)
            ]);

            $resumeId = $this->db->lastInsertId();

            return [
                'success' => true,
                'message' => 'Resume uploaded and analyzed successfully!',
                'resume_id' => $resumeId,
                'analysis' => $analysis
            ];
        } catch (PDOException $e) {
            error_log("Resume save error: " . $e->getMessage());
            unlink($filePath);
            return ['success' => false, 'message' => 'Failed to save analysis.'];
        }
    }

    public function getHistory()
    {
        try {
            $stmt = $this->db->prepare("
                SELECT id, original_name, job_role, ats_score, created_at 
                FROM resumes 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            $stmt->execute([$this->userId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get history error: " . $e->getMessage());
            return [];
        }
    }

    public function getAnalysis($resumeId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM resumes 
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$resumeId, $this->userId]);
            $resume = $stmt->fetch();

            if ($resume) {
                $resume['ai_feedback'] = json_decode($resume['ai_feedback'], true);
            }

            return $resume;
        } catch (PDOException $e) {
            error_log("Get analysis error: " . $e->getMessage());
            return null;
        }
    }

    public function deleteResume($resumeId)
    {
        try {
            // Get file path first
            $stmt = $this->db->prepare("SELECT file_path FROM resumes WHERE id = ? AND user_id = ?");
            $stmt->execute([$resumeId, $this->userId]);
            $resume = $stmt->fetch();

            if ($resume) {
                // Delete file
                $filePath = UPLOAD_DIR . $resume['file_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                // Delete database record
                $stmt = $this->db->prepare("DELETE FROM resumes WHERE id = ? AND user_id = ?");
                $stmt->execute([$resumeId, $this->userId]);

                return ['success' => true, 'message' => 'Resume deleted successfully.'];
            }

            return ['success' => false, 'message' => 'Resume not found.'];
        } catch (PDOException $e) {
            error_log("Delete resume error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete resume.'];
        }
    }
}
