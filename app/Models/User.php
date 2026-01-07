<?php

require_once __DIR__ . '/../Database.php';

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function createOrUpdate($data) {
        // Simple check if user exists (Assuming single user app for now, id=1)
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE id = 1");
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            $sql = "UPDATE users SET name = :name, age = :age, height = :height, weight = :weight, gender = :gender, activity_level = :activity_level, health_condition = :health_condition, diet_goal = :diet_goal WHERE id = 1";
        } else {
            $sql = "INSERT INTO users (id, name, age, height, weight, gender, activity_level, health_condition, diet_goal) VALUES (1, :name, :age, :height, :weight, :gender, :activity_level, :health_condition, :diet_goal)";
        }

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':age' => $data['age'],
            ':height' => $data['height'],
            ':weight' => $data['weight'],
            ':gender' => $data['gender'],
            ':activity_level' => $data['activity_level'],
            ':health_condition' => $data['health_condition'],
            ':diet_goal' => $data['diet_goal']
        ]);
    }

    public function get() {
        $stmt = $this->pdo->query("SELECT * FROM users WHERE id = 1");
        return $stmt->fetch();
    }
}
