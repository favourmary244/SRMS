<?php

// =============================
// SESSION HANDLER
// =============================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Get logged-in user role
function getUserRole() {
    return $_SESSION['role'] ?? null;
}

// Get logged-in user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Redirect helper
function redirect($path) {
    header("Location: $path");
    exit();
}

?>