<?php
// Database configuration
$host = '127.0.0.1';
$dbname = 'poll_system';
$username = 'root';
$password = '';   // your empty password

try {
    // Include the database name in the DSN
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>