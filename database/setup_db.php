<?php

$dbPath = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        age INTEGER,
        height REAL, -- in cm
        weight REAL, -- in kg
        gender TEXT,
        activity_level TEXT,
        health_condition TEXT,
        diet_goal TEXT
    )");

    // Logs Table (Food entries)
    $pdo->exec("CREATE TABLE IF NOT EXISTS logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        food_description TEXT,
        calories INTEGER,
        protein REAL,
        fat REAL,
        carbs REAL,
        ai_analysis TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    
    // Configuration Table (for API Key)
    $pdo->exec("CREATE TABLE IF NOT EXISTS config (
        key TEXT PRIMARY KEY,
        value TEXT
    )");

    echo "Database setup successfully.\n";

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
