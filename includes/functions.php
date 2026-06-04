<?php

// =============================
// GENERAL FUNCTIONS
// =============================

include_once __DIR__ . '/../config/db.php';

// Clean input (security against injection)
function cleanInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Hash password (MISSING BEFORE — THIS WAS YOUR BUG)
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Log system activity
function logAction($conn, $role, $user_id, $action) {
    $stmt = $conn->prepare("
        INSERT INTO audit_logs (user_role, user_id, action) 
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$role, $user_id, $action]);
}

// Grade calculator
function getGradePoint($score) {
    if ($score >= 70) return [5, 'A'];
    if ($score >= 60) return [4, 'B'];
    if ($score >= 50) return [3, 'C'];
    if ($score >= 45) return [2, 'D'];
    if ($score >= 40) return [1, 'E'];
    return [0, 'F'];
}

?>