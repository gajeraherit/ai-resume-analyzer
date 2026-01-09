<?php

/**
 * AI Analyzer Service
 * Integrates with Google Gemini API for resume analysis
 */

class AIAnalyzer
{

    private $apiKey;
    private $apiUrl;

    public function __construct()
    {
        $this->apiKey = GEMINI_API_KEY;
        $this->apiUrl = GEMINI_API_URL . '?key=' . $this->apiKey;
    }

    public function analyzeResume($resumeText, $jobRole)
    {
        $prompt = $this->buildPrompt($resumeText, $jobRole);

        try {
            $response = $this->callGeminiAPI($prompt);
            return $this->parseResponse($response);
        } catch (Exception $e) {
            error_log("AI Analysis Error: " . $e->getMessage());
            return $this->getFallbackResponse();
        }
    }

    private function buildPrompt($resumeText, $jobRole)
    {
        $roleDescription = JOB_ROLES[$jobRole] ?? 'General';

        $prompt = "You are an expert ATS (Applicant Tracking System) Resume Analyzer. Analyze the following resume for a {$roleDescription} position.\n\n";
        $prompt .= "Resume Text:\n{$resumeText}\n\n";
        $prompt .= "Provide a structured analysis in the following JSON format (respond ONLY with valid JSON, no additional text):\n";
        $prompt .= "{\n";
        $prompt .= '  "ats_score": <number between 0-100>,' . "\n";
        $prompt .= '  "extracted_skills": [<array of skills found in resume>],' . "\n";
        $prompt .= '  "missing_skills": [<array of important skills missing for this role>],' . "\n";
        $prompt .= '  "improvement_suggestions": [<array of 3-5 actionable suggestions>],' . "\n";
        $prompt .= '  "summary": "<brief professional feedback in 2-3 sentences>"' . "\n";
        $prompt .= "}\n\n";
        $prompt .= "Ensure the response is valid JSON only.";

        return $prompt;
    }

    private function callGeminiAPI($prompt)
    {
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 2048,
            ]
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new Exception("API request failed with status code: {$httpCode}");
        }

        return $response;
    }

    private function parseResponse($response)
    {
        $data = json_decode($response, true);

        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("Invalid API response structure");
        }

        $text = $data['candidates'][0]['content']['parts'][0]['text'];

        // Extract JSON from response (sometimes wrapped in markdown)
        if (preg_match('/```json\s*(.*?)\s*```/s', $text, $matches)) {
            $text = $matches[1];
        } elseif (preg_match('/```\s*(.*?)\s*```/s', $text, $matches)) {
            $text = $matches[1];
        }

        $analysis = json_decode($text, true);

        if (!$analysis || !isset($analysis['ats_score'])) {
            throw new Exception("Failed to parse AI response");
        }

        // Validate and sanitize
        return [
            'ats_score' => max(0, min(100, intval($analysis['ats_score']))),
            'extracted_skills' => array_slice($analysis['extracted_skills'] ?? [], 0, 20),
            'missing_skills' => array_slice($analysis['missing_skills'] ?? [], 0, 15),
            'improvement_suggestions' => array_slice($analysis['improvement_suggestions'] ?? [], 0, 10),
            'summary' => substr($analysis['summary'] ?? 'Analysis completed.', 0, 500)
        ];
    }

    private function getFallbackResponse()
    {
        return [
            'ats_score' => 0,
            'extracted_skills' => [],
            'missing_skills' => [],
            'improvement_suggestions' => ['Unable to analyze resume at this time. Please try again later.'],
            'summary' => 'Analysis service temporarily unavailable.'
        ];
    }
}
