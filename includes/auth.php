<?php

// =============================
// AUTH HELPERS
// =============================

include_once __DIR__ . '/../config/db.php';
include_once 'session.php';

// Login checker
function checkLogin() {
    if (!isLoggedIn()) {
        redirect("../index.php");
    }
}

// Role checker
function checkRole($role) {
    if (!isLoggedIn() || getUserRole() !== $role) {
        redirect("../dashboard.php");
    }
}

// Password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Password verify
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

?>