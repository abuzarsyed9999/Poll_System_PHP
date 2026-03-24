<?php
require 'config/database.php';   // Include the database connection

try {
    // Create the database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS poll_system");
    $pdo->exec("USE poll_system");

    // Create the polls table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS polls (
            id INT AUTO_INCREMENT PRIMARY KEY,
            question VARCHAR(255) NOT NULL,
            option1 VARCHAR(100) NOT NULL,
            option2 VARCHAR(100) NOT NULL,
            option3 VARCHAR(100),
            option4 VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create the votes table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS votes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            poll_id INT NOT NULL,
            option_number TINYINT NOT NULL,
            ip_address VARCHAR(45),
            voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (poll_id) REFERENCES polls(id) ON DELETE CASCADE
        )
    ");

    // Insert a sample poll if no polls exist
    $check = $pdo->query("SELECT COUNT(*) FROM polls")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("
            INSERT INTO polls (question, option1, option2, option3, option4)
            VALUES ('What is your favorite programming language?', 'PHP', 'JavaScript', 'Python', 'Java')
        ");
    }

    echo "✅ Database setup successful!";
} catch(PDOException $e) {
    die("❌ Setup failed: " . $e->getMessage());
}
?>