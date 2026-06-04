<?php

include_once 'session.php';

function requireRole($role) {

    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit();
    }

    if ($_SESSION['role'] !== $role) {
        // log suspicious access attempt (optional future upgrade)
        header("Location: ../dashboard.php");
        exit();
    }
}

?>