<?php

/**
 * Input Validation Utilities
 */

class Validator
{

    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validatePassword($password)
    {
        // At least 6 characters
        return strlen($password) >= 6;
    }

    public static function validateName($name)
    {
        // At least 2 characters, only letters and spaces
        return strlen($name) >= 2 && preg_match("/^[a-zA-Z\s]+$/", $name);
    }

    public static function sanitizeString($string)
    {
        return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
    }

    public static function validateFileExtension($filename, $allowedExtensions)
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($extension, $allowedExtensions);
    }

    public static function validateFileSize($fileSize, $maxSize)
    {
        return $fileSize <= $maxSize && $fileSize > 0;
    }

    public static function validateJobRole($role)
    {
        return array_key_exists($role, JOB_ROLES);
    }

    public static function generateSecureFilename($originalName)
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        return uniqid('resume_', true) . '_' . time() . '.' . $extension;
    }
}
