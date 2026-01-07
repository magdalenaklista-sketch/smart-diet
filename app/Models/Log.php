<?php

require_once __DIR__ . '/../Database.php';

class Log {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function add($userId, $description, $analysis) {
        $sql = "INSERT INTO logs (user_id, food_description, calories, protein, fat, carbs, ai_analysis) VALUES (:user_id, :description, :calories, :protein, :fat, :carbs, :analysis)";
        $stmt = $this->pdo->prepare($sql);
        
        // Decode analysis JSON
        $data = json_decode($analysis, true);

        return $stmt->execute([
            ':user_id' => $userId,
            ':description' => $description,
            ':calories' => $data['calories'] ?? 0,
            ':protein' => $data['protein'] ?? 0,
            ':fat' => $data['fat'] ?? 0,
            ':carbs' => $data['carbs'] ?? 0,
            ':analysis' => $analysis // Store full JSON for advice
        ]);
    }

    public function getLogs($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM logs WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    public function getTodayLogs($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM logs WHERE user_id = :user_id AND date(created_at) = date('now') ORDER BY created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
