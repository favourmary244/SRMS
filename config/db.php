<?php

// =============================
// DATABASE CONFIGURATION FILE
// Project: Student Result Management System
// =============================

// Database credentials
$host = "localhost";
$db_name = "student-result-system";
$username = "root";
$password = "";

// Try to establish connection using PDO
try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8",
        $username,
        $password
    );

    // Set error mode to exception (important for debugging)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: Set default fetch mode
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If connection fails, stop system
    die("Database Connection Failed: " . $e->getMessage());
}

?>