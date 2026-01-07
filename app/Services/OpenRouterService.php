<?php

require_once __DIR__ . '/../Database.php';

class OpenRouterService {
    private $apiKey;
    private $baseUrl = 'https://openrouter.ai/api/v1';

    public function __construct() {
        $this->apiKey = $this->getApiKey();
    }

    private function getApiKey() {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query("SELECT value FROM config WHERE key = 'openrouter_api_key'");
        $result = $stmt->fetch();
        return $result ? $result['value'] : null;
    }

    public function setApiKey($key) {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO config (key, value) VALUES ('openrouter_api_key', :value)");
        return $stmt->execute([':value' => $key]);
    }

    public function analyzeFood($description, $userProfile) {
        if (!$this->apiKey) {
            return ['error' => 'API Key not configured'];
        }

        $prompt = "Analyze the following food item: '$description'. \n" .
                  "User Context: {$userProfile['age']} years old, {$userProfile['gender']}, Goal: {$userProfile['diet_goal']}, Condition: {$userProfile['health_condition']}.\n" .
                  "Return a JSON object ONLY with the following keys: 'calories' (int), 'protein' (float, g), 'fat' (float, g), 'carbs' (float, g), 'advice' (string, max 50 words, health advice based on user context). Do not include markdown code blocks.";

        $data = [
            'model' => 'google/gemini-2.0-flash-001', // Efficient and good for this
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ]
        ];

        return $this->makeRequest('/chat/completions', $data);
    }

    private function makeRequest($endpoint, $data) {
        $ch = curl_init($this->baseUrl . $endpoint);
        
        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
            'HTTP-Referer: http://localhost:8000', // Required by OpenRouter
            'X-Title: Smart Diet Desktop'
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Disable SSL verification for local dev if needed (simplifies "desktop" feel setups) 
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            return ['error' => 'Request Error: ' . curl_error($ch)];
        }
        
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if (isset($result['choices'][0]['message']['content'])) {
            $content = $result['choices'][0]['message']['content'];
            // Clean markdown if present
            $content = str_replace('```json', '', $content);
            $content = str_replace('```', '', $content);
            return json_decode(trim($content), true);
        }

        return ['error' => 'Invalid AI Response', 'raw' => $result];
    }
}
