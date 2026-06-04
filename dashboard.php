<?php

include('includes/session.php');

// If user is not logged in
if (!isLoggedIn()) {
    header("Location: index.php");
    exit();
}

// Route user based on role
switch (getUserRole()) {

    case 'admin':
        header("Location: admin/dashboard.php");
        exit();

    case 'lecturer':
        header("Location: lecturer/dashboard.php");
        exit();

    case 'student':
        header("Location: student/dashboard.php");
        exit();

    default:
        // If role is unknown, logout for safety
        header("Location: logout.php");
        exit();
}

?>