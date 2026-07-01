<?php
session_start();

// Store role before destroying session
$role = $_SESSION['role'] ?? null;

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect based on role (optional but clean UX)
if ($role === 'admin') {
    header("Location: auth/admin_login.php");
    exit();
}

if ($role === 'lecturer') {
    header("Location: auth/lecturer_login.php");
    exit();
}

if ($role === 'student') {
    header("Location: auth/student_login.php");
    exit();
}

// fallback
header("Location: index.php");
exit();
?>