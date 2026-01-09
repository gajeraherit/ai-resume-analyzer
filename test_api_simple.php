<?php

/**
 * Simple API test with detailed error output
 */

require_once __DIR__ . '/config/config.php';

echo "Testing Gemini API Connection\n";
echo "==============================\n\n";

$apiKey = GEMINI_API_KEY;
$apiUrl = GEMINI_API_URL . '?key=' . $apiKey;

echo "API URL: " . $apiUrl . "\n\n";

$testPrompt = "Say 'Hello, API is working!' in JSON format with a field called 'message'.";

$data = [
    'contents' => [
        [
            'parts' => [
                ['text' => $testPrompt]
            ]
        ]
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

echo "Sending request...\n";
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "\nHTTP Status Code: " . $httpCode . "\n";

if ($curlError) {
    echo "cURL Error: " . $curlError . "\n";
}

echo "\nResponse:\n";
echo $response . "\n";

if ($httpCode === 200) {
    echo "\n✓ API is working correctly!\n";
} else {
    echo "\n❌ API request failed!\n";
    echo "Please check:\n";
    echo "1. API key is valid\n";
    echo "2. API URL is correct\n";
    echo "3. Internet connection is working\n";
}
