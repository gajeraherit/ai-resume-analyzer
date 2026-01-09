<?php

/**
 * Resume Parser Service
 * Extracts text from PDF and DOCX files for AI analysis
 */

class ResumeParser
{
    /**
     * Extract text from resume file
     * @param string $filePath Absolute path to the resume file
     * @return string|false Extracted text or false on failure
     */
    public static function extractText($filePath)
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            error_log("ResumeParser: File not found or not readable: {$filePath}");
            return false;
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        try {
            switch ($extension) {
                case 'pdf':
                    return self::extractFromPDF($filePath);
                case 'docx':
                    return self::extractFromDOCX($filePath);
                default:
                    error_log("ResumeParser: Unsupported file type: {$extension}");
                    return false;
            }
        } catch (Exception $e) {
            error_log("ResumeParser: Extraction error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Extract text from PDF file
     * @param string $filePath Path to PDF file
     * @return string|false Extracted text or false on failure
     */
    private static function extractFromPDF($filePath)
    {
        // Try using pdftotext command if available
        $pdftotextPath = self::findPdfToText();

        if ($pdftotextPath) {
            $outputFile = sys_get_temp_dir() . '/' . uniqid('pdf_') . '.txt';
            $command = escapeshellarg($pdftotextPath) . ' ' . escapeshellarg($filePath) . ' ' . escapeshellarg($outputFile);

            exec($command, $output, $returnCode);

            if ($returnCode === 0 && file_exists($outputFile)) {
                $text = file_get_contents($outputFile);
                unlink($outputFile);

                if ($text) {
                    return self::cleanText($text);
                }
            }
        }

        // Fallback: Try to extract text using basic PDF parsing
        // This is a simple approach that works for text-based PDFs
        $content = file_get_contents($filePath);

        if ($content === false) {
            return false;
        }

        // Extract text between stream markers
        $text = '';
        if (preg_match_all('/stream\s*(.+?)\s*endstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                // Try to decode if it's a text stream
                $decoded = @gzuncompress($stream);
                if ($decoded !== false) {
                    $text .= $decoded . ' ';
                } else {
                    $text .= $stream . ' ';
                }
            }
        }

        // Extract readable text using regex
        if (preg_match_all('/\((.*?)\)/s', $content, $matches)) {
            foreach ($matches[1] as $match) {
                $text .= $match . ' ';
            }
        }

        // If we got some text, clean and return it
        if (!empty(trim($text))) {
            return self::cleanText($text);
        }

        error_log("ResumeParser: Failed to extract text from PDF: {$filePath}");
        return false;
    }

    /**
     * Extract text from DOCX file
     * @param string $filePath Path to DOCX file
     * @return string|false Extracted text or false on failure
     */
    private static function extractFromDOCX($filePath)
    {
        if (!class_exists('ZipArchive')) {
            error_log("ResumeParser: ZipArchive class not available");
            return false;
        }

        $zip = new ZipArchive();

        if ($zip->open($filePath) !== true) {
            error_log("ResumeParser: Failed to open DOCX file as ZIP: {$filePath}");
            return false;
        }

        // Read the main document XML
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            error_log("ResumeParser: Failed to extract document.xml from DOCX");
            return false;
        }

        // Parse XML and extract text
        $dom = new DOMDocument();

        // Suppress warnings for malformed XML
        $previousValue = libxml_use_internal_errors(true);
        $dom->loadXML($xml);
        libxml_clear_errors();
        libxml_use_internal_errors($previousValue);

        // Extract all text nodes
        $text = '';
        $textNodes = $dom->getElementsByTagName('t');

        foreach ($textNodes as $node) {
            $text .= $node->nodeValue . ' ';
        }

        // Also extract text from tables
        $tableNodes = $dom->getElementsByTagName('tc');
        foreach ($tableNodes as $node) {
            $text .= $node->nodeValue . ' ';
        }

        if (empty(trim($text))) {
            error_log("ResumeParser: No text extracted from DOCX: {$filePath}");
            return false;
        }

        return self::cleanText($text);
    }

    /**
     * Clean and normalize extracted text
     * @param string $text Raw extracted text
     * @return string Cleaned text
     */
    private static function cleanText($text)
    {
        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Remove excessive whitespace
        $text = preg_replace('/\s+/', ' ', $text);

        // Remove control characters except newlines and tabs
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text);

        // Trim
        $text = trim($text);

        return $text;
    }

    /**
     * Find pdftotext executable
     * @return string|null Path to pdftotext or null if not found
     */
    private static function findPdfToText()
    {
        // Common paths for pdftotext
        $possiblePaths = [
            'C:\Program Files\poppler\bin\pdftotext.exe',
            'C:\Program Files (x86)\poppler\bin\pdftotext.exe',
            'C:\xampp\poppler\bin\pdftotext.exe',
            '/usr/bin/pdftotext',
            '/usr/local/bin/pdftotext',
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        // Try to find it in PATH
        $command = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where pdftotext' : 'which pdftotext';
        exec($command, $output, $returnCode);

        if ($returnCode === 0 && !empty($output[0])) {
            return trim($output[0]);
        }

        return null;
    }
}
