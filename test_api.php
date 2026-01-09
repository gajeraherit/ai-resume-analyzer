<?php

/**
 * Test script to verify Gemini API connection
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/AIAnalyzer.php';

echo "=== Gemini API Test ===\n\n";

// Check if API key is set
if (empty(GEMINI_API_KEY) || GEMINI_API_KEY === 'YOUR_API_KEY_HERE') {
    echo "❌ ERROR: Gemini API key is not configured!\n";
    echo "Please add your API key to config/config.php\n";
    exit(1);
}

echo "✓ API Key is configured\n";
echo "API URL: " . GEMINI_API_URL . "\n\n";

// Test with sample resume text
$sampleResume = "John Doe
Software Developer
Email: john@example.com
Phone: (555) 123-4567

SKILLS:
- JavaScript, React, Node.js
- HTML5, CSS3, Bootstrap
- Git, REST APIs
- MySQL, MongoDB

EXPERIENCE:
Frontend Developer at Tech Corp (2020-2023)
- Developed responsive web applications using React
- Collaborated with backend team on API integration
- Improved page load time by 40%

EDUCATION:
Bachelor of Science in Computer Science
University of Technology (2016-2020)
";

echo "Testing AI analysis with sample resume...\n\n";

$analyzer = new AIAnalyzer();
$result = $analyzer->analyzeResume($sampleResume, 'frontend');

echo "=== Analysis Result ===\n";
echo "ATS Score: " . $result['ats_score'] . "/100\n";
echo "Extracted Skills: " . count($result['extracted_skills']) . " skills found\n";
echo "Missing Skills: " . count($result['missing_skills']) . " skills\n";
echo "Suggestions: " . count($result['improvement_suggestions']) . " suggestions\n";
echo "\nSummary: " . $result['summary'] . "\n";

if ($result['ats_score'] === 0) {
    echo "\n❌ Analysis failed - check error logs for details\n";
} else {
    echo "\n✓ Analysis successful!\n";
}
