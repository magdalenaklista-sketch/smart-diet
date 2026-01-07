<?php
// Simple Router & Controller
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Log.php';
require_once __DIR__ . '/../app/Services/OpenRouterService.php';

session_start();

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

$userModel = new User();
$logModel = new Log();
$osService = new OpenRouterService();

$user = $userModel->get();

// Calculate Target Calories
$dailyTarget = 2000; // Default
if ($user) {
    // Mifflin-St Jeor Equation
    $bmr = (10 * $user['weight']) + (6.25 * $user['height']) - (5 * $user['age']);
    $bmr += ($user['gender'] === 'Male') ? 5 : -161;

    $multipliers = [
        'Sedentary' => 1.2,
        'Light' => 1.375,
        'Moderate' => 1.55,
        'Active' => 1.725
    ];
    $activity = $multipliers[$user['activity_level']] ?? 1.2;
    $tdee = $bmr * $activity;

    $goals = [
        'Lose' => -500,
        'Gain' => 500,
        'Maintain' => 0
    ];
    $goalAdj = $goals[$user['diet_goal']] ?? 0;
    
    $dailyTarget = round($tdee + $goalAdj);
}

// Router
switch ($path) {
    case '/':
        $page = 'home';
        $logs = $logModel->getTodayLogs($user['id'] ?? 1);
        
        $todayCalories = 0;
        $todayProtein = 0;
        $todayFat = 0;
        $todayCarbs = 0;
        
        foreach ($logs as $log) {
            $todayCalories += $log['calories'];
            $todayProtein += $log['protein'];
            $todayFat += $log['fat'];
            $todayCarbs += $log['carbs'];
        }
        
        $view = __DIR__ . '/../views/home.php';
        break;

    case '/profile':
        $page = 'profile';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel->createOrUpdate($_POST);
            if (!empty($_POST['api_key'])) {
                $osService->setApiKey($_POST['api_key']);
            }
            header('Location: /profile');
            exit;
        }
        // Get API Key for display (masked usually, but here simple)
        // Accessing private helper via reflection or just re-querying if strict, 
        // but for this scope, let's just use the service getter if public or query pdo
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query("SELECT value FROM config WHERE key = 'openrouter_api_key'");
        $keyRes = $stmt->fetch();
        $apiKey = $keyRes ? $keyRes['value'] : '';

        $user = $userModel->get(); // Refresh
        $view = __DIR__ . '/../views/profile.php';
        break;

    case '/entry':
        $page = 'entry';
        $recentLogs = $logModel->getLogs($user['id'] ?? 1);
        $lastLog = null;
        if (!empty($recentLogs)) {
            $lastLog = $recentLogs[0];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $description = $_POST['description'];
            $analysis = $osService->analyzeFood($description, $user);
            
            if (!isset($analysis['error'])) {
                $logModel->add($user['id'] ?? 1, $description, json_encode($analysis));
                header('Location: /entry');
                exit;
            } else {
                echo "<script>alert('AI Error: " . addslashes($analysis['error']) . "');</script>";
            }
        }
        $view = __DIR__ . '/../views/entry.php';
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        exit;
}

include __DIR__ . '/../views/layout.php';
