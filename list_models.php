<?php

/**
 * List available Gemini models
 */

$apiKey = 'AIzaSyAdRp3ueHJfuFh1rPCrzxHm-TE7RQjQ9LU';
$listUrl = 'https://generativelanguage.googleapis.com/v1beta/models?key=' . $apiKey;

echo "Fetching available Gemini models...\n\n";

$ch = curl_init($listUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status: " . $httpCode . "\n\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);

    if (isset($data['models'])) {
        echo "Available Models:\n";
        echo "=================\n\n";

        foreach ($data['models'] as $model) {
            $name = $model['name'] ?? 'Unknown';
            $displayName = $model['displayName'] ?? '';
            $description = $model['description'] ?? '';

            echo "Name: " . $name . "\n";
            if ($displayName) echo "Display Name: " . $displayName . "\n";
            if ($description) echo "Description: " . substr($description, 0, 100) . "...\n";

            // Check if it supports generateContent
            if (isset($model['supportedGenerationMethods'])) {
                echo "Supported Methods: " . implode(', ', $model['supportedGenerationMethods']) . "\n";
            }

            echo "\n";
        }
    } else {
        echo "No models found in response\n";
        echo $response . "\n";
    }
} else {
    echo "Failed to fetch models\n";
    echo "Response: " . $response . "\n";
}
