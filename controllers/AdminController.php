<?php

/**
 * Admin Controller
 * Handles admin dashboard operations and management functions
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';

class AdminController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats()
    {
        try {
            $stats = [];

            // Total users
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users");
            $stats['total_users'] = $stmt->fetch()['count'];

            // Active users
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
            $stats['active_users'] = $stmt->fetch()['count'];

            // Total resumes
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM resumes");
            $stats['total_resumes'] = $stmt->fetch()['count'];

            // Average ATS score
            $stmt = $this->db->query("SELECT AVG(ats_score) as avg_score FROM resumes");
            $stats['avg_ats_score'] = round($stmt->fetch()['avg_score'] ?? 0, 1);

            // Recent users (last 7 days)
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
            $stats['recent_users'] = $stmt->fetch()['count'];

            // Recent resumes (last 7 days)
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM resumes WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
            $stats['recent_resumes'] = $stmt->fetch()['count'];

            return $stats;
        } catch (PDOException $e) {
            error_log("Get stats error: " . $e->getMessage());
            return [
                'total_users' => 0,
                'active_users' => 0,
                'total_resumes' => 0,
                'avg_ats_score' => 0,
                'recent_users' => 0,
                'recent_resumes' => 0
            ];
        }
    }

    /**
     * Get all users with optional filtering
     */
    public function getAllUsers($search = '', $status = '')
    {
        try {
            $sql = "SELECT id, name, email, is_active, created_at FROM users WHERE 1=1";
            $params = [];

            if (!empty($search)) {
                $sql .= " AND (name LIKE ? OR email LIKE ?)";
                $searchTerm = "%{$search}%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            if ($status !== '') {
                $sql .= " AND is_active = ?";
                $params[] = $status === 'active' ? 1 : 0;
            }

            $sql .= " ORDER BY created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get users error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Toggle user active status
     */
    public function toggleUserStatus($userId)
    {
        try {
            $stmt = $this->db->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$userId]);
            return ['success' => true, 'message' => 'User status updated successfully.'];
        } catch (PDOException $e) {
            error_log("Toggle user error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to update user status.'];
        }
    }

    /**
     * Delete user and their resumes
     */
    public function deleteUser($userId)
    {
        try {
            // Delete user's resumes first
            $stmt = $this->db->prepare("SELECT file_path FROM resumes WHERE user_id = ?");
            $stmt->execute([$userId]);
            $resumes = $stmt->fetchAll();

            foreach ($resumes as $resume) {
                $filePath = UPLOAD_DIR . $resume['file_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Delete resume records
            $stmt = $this->db->prepare("DELETE FROM resumes WHERE user_id = ?");
            $stmt->execute([$userId]);

            // Delete user
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);

            return ['success' => true, 'message' => 'User deleted successfully.'];
        } catch (PDOException $e) {
            error_log("Delete user error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete user.'];
        }
    }

    /**
     * Get all resumes with optional filtering
     */
    public function getAllResumes($search = '', $jobRole = '')
    {
        try {
            $sql = "SELECT r.*, u.name as user_name, u.email as user_email 
                    FROM resumes r 
                    JOIN users u ON r.user_id = u.id 
                    WHERE 1=1";
            $params = [];

            if (!empty($search)) {
                $sql .= " AND (r.original_name LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
                $searchTerm = "%{$search}%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            if (!empty($jobRole)) {
                $sql .= " AND r.job_role = ?";
                $params[] = $jobRole;
            }

            $sql .= " ORDER BY r.created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get resumes error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Delete resume
     */
    public function deleteResume($resumeId)
    {
        try {
            // Get file path
            $stmt = $this->db->prepare("SELECT file_path FROM resumes WHERE id = ?");
            $stmt->execute([$resumeId]);
            $resume = $stmt->fetch();

            if ($resume) {
                // Delete file
                $filePath = UPLOAD_DIR . $resume['file_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                // Delete database record
                $stmt = $this->db->prepare("DELETE FROM resumes WHERE id = ?");
                $stmt->execute([$resumeId]);

                return ['success' => true, 'message' => 'Resume deleted successfully.'];
            }

            return ['success' => false, 'message' => 'Resume not found.'];
        } catch (PDOException $e) {
            error_log("Delete resume error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete resume.'];
        }
    }
}
