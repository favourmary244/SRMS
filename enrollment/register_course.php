<?php
// 1. ERROR REPORTING ENGINE (Keeps development transparent and safe)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../includes/role_guard.php');
requireRole('student');

include('../config/db.php');
include('../includes/functions.php');

$student_id = $_SESSION['user_id'];
$student_level = $_SESSION['level'] ?? 'N/A';
$student_name = $_SESSION['name'] ?? 'Student';

// Fetch open courses mapped directly to the student's level tier
$stmt = $conn->prepare("SELECT * FROM courses WHERE level = ? ORDER BY course_code ASC");
$stmt->execute([$student_level]);
$courses = $stmt->fetchAll();

// Handle enrollment engine transactions
if (isset($_POST['enroll'])) {
    if (!empty($_POST['course_ids'])) {
        foreach ($_POST['course_ids'] as $course_id) {
            $check = $conn->prepare("
                SELECT * FROM enrollments
                WHERE student_id = ? AND course_id = ?
            ");
            $check->execute([$student_id, $course_id]);

            if ($check->rowCount() == 0) {
                $insert = $conn->prepare("
                    INSERT INTO enrollments
                    (student_id, course_id, session)
                    VALUES (?, ?, ?)
                ");
                $insert->execute([
                    $student_id,
                    $course_id,
                    "2025/2026"
                ]);
            }
        }
        header("Location: registered_courses.php");
        exit();
    } else {
        $error = "Selection Error: Please click at least one checkbox package to submit your course enrollment allocation.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Course Enrollment | StudentPortal</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* GLOBAL & BASE STYLING */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: #f8fafc;
    color: #1e293b;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* MAIN TOP HEADER (NAVBAR) */
header.main-navbar {
    background: #0f172a;
    color: #ffffff;
    padding: 0 40px;
    height: 70px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-brand h1 {
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: #38bdf8;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 25px;
}

.nav-menu a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: color 0.2s ease;
}

.nav-menu a:hover, .nav-menu a.active {
    color: #ffffff;
}

.nav-menu a.logout-link {
    color: #f87171;
}
.nav-menu a.logout-link:hover {
    color: #ef4444;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-left: 15px;
    border-left: 1px solid #334155;
}

.user-avatar {
    width: 36px;
    height: 36px;
    background: #38bdf8;
    color: #0f172a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-size: 0.85rem;
    font-weight: 600;
    color: #f8fafc;
}

.user-role {
    font-size: 0.75rem;
    color: #94a3b8;
}

/* CONTAINER ARCHITECTURE */
.container {
    width: 90%;
    max-width: 1000px;
    margin: 50px auto;
    flex: 1;
}

/* PAGE INTRO HEADER */
.page-header-box {
    margin-bottom: 25px;
    text-align: left;
}

.page-header-box h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
}

.page-header-box p {
    color: #64748b;
    font-size: 0.95rem;
    margin-top: 4px;
}

/* SEMANTIC STATUS SYSTEM ALERTS */
.alert-banner {
    padding: 14px 18px;
    font-size: 0.9rem;
    font-weight: 500;
    border-radius: 8px;
    margin-bottom: 25px;
}
.alert-danger {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* ENROLLMENT CARD & FORM PACKAGING */
.enrollment-wrapper-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}

.table-box {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 16px 24px;
    border-bottom: 1px solid #e2e8f0;
}

td {
    padding: 16px 24px;
    font-size: 0.95rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
    transition: background-color 0.15s ease;
}

tr:hover td {
    background-color: #f8fafc;
}

/* CUSTOM APP BADGES & INPUTS */
.badge-code {
    background: #e0f2fe;
    color: #0369a1;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-block;
}

.badge-unit {
    background: #f1f5f9;
    color: #475569;
    font-weight: 500;
    font-size: 0.85rem;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-block;
}

input[type="checkbox"].selection-check {
    width: 18px;
    height: 18px;
    accent-color: #2563eb;
    cursor: pointer;
    vertical-align: middle;
}

/* BOTTOM ACTION SUBMIT PANEL */
.submission-bar-deck {
    background: #f8fafc;
    padding: 20px 24px;
    border-top: 1px solid #e2e8f0;
    text-align: right;
}

button.btn-enroll-action {
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 12px 28px;
    border-radius: 6px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

button.btn-enroll-action:hover {
    background: #1d4ed8;
}

/* EMPTY STATE CONTEXT BOX */
.empty-state-card {
    background: #ffffff;
    padding: 65px 40px;
    text-align: center;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.empty-state-card p {
    color: #64748b;
    font-size: 1rem;
    font-weight: 500;
}

/* COMPREHENSIVE FOOTER DESIGN */
footer.main-footer {
    background: #0f172a;
    color: #94a3b8;
    font-size: 0.85rem;
    margin-top: 80px;
    border-top: 1px solid #1e293b;
    width: 100%;
}

.footer-top {
    max-width: 1200px;
    width: 90%;
    margin: 0 auto;
    padding: 40px 0;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 40px;
}

@media (max-width: 768px) {
    .footer-top { grid-template-columns: 1fr; gap: 30px; }
}

.footer-col h4 {
    color: #f8fafc;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.footer-col p { line-height: 1.6; }
.footer-col ul { list-style: none; }
.footer-col ul li { margin-bottom: 10px; }
.footer-col ul li a { color: #94a3b8; text-decoration: none; transition: color 0.15s ease; }
.footer-col ul li a:hover { color: #38bdf8; }

.footer-bottom { border-top: 1px solid #1e293b; padding: 20px 0; text-align: center; }
.footer-bottom-container { max-width: 1200px; width: 90%; margin: 0 auto; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
.footer-bottom-links a { color: #64748b; text-decoration: none; margin-left: 20px; }
.footer-bottom-links a:hover { color: #cbd5e1; }
</style>
</head>
<body>

<header class="main-navbar">
    <div class="nav-brand">
        <h1>StudentPortal</h1>
    </div>
    <div class="nav-menu">
        <a href="../student/dashboard.php">Dashboard</a>
        <a href="course_list.php">Available Courses</a>
        <a href="register_course.php" class="active">Enroll</a>
        <a href="registered_courses.php">My Courses</a>
        <a href="../student/result_slip.php">Results</a>
        <a href="../logout.php" class="logout-link">Logout</a>
        
        <div class="user-profile">
            <div class="user-avatar">
                <?= strtoupper(substr($student_name, 0, 2)) ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($student_name) ?></span>
                <span class="user-role">Student</span>
            </div>
        </div>
    </div>
</header>

<div class="container">
    <div class="page-header-box">
        <h2>Course Enrollment</h2>
        <p>Select your authorized level core modules below to append them to your current session grade sheet profile</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert-banner alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if(count($courses) > 0): ?>
    <div class="enrollment-wrapper-card">
        <form method="POST">
            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px; text-align: center;">Select</th>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th style="text-align: right;">Credit Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $c): ?>
                        <tr>
                            <td style="text-align: center;">
                                <input 
                                    type="checkbox" 
                                    name="course_ids[]" 
                                    value="<?= $c['id'] ?>" 
                                    class="selection-check"
                                >
                            </td>
                            <td>
                                <span class="badge-code"><?= htmlspecialchars($c['course_code']) ?></span>
                            </td>
                            <td style="font-weight: 500; color: #1e293b;">
                                <?= htmlspecialchars($c['course_title']) ?>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge-unit"><?= htmlspecialchars($c['credit_unit']) ?> Units</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="submission-bar-deck">
                <button type="submit" name="enroll" class="btn-enroll-action">
                    Enroll Selected Modules
                </button>
            </div>
        </form>
    </div>
    <?php else: ?>
        <div class="empty-state-card">
            <p>No enrollment courses are currently open or configured for your current academic level tier.</p>
        </div>
    <?php endif; ?>
</div>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h4>Student Portal</h4>
            <p>An integrated administrative ecosystem tailored for students to monitor academic registrations, review semester grades, and manage course enrollments securely.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Shortcuts</h4>
            <ul>
                <li><a href="../student/dashboard.php">Dashboard Hub</a></li>
                <li><a href="course_list.php">Course Directory</a></li>
                <li><a href="registered_courses.php">My Approved Registrations</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>System & Support</h4>
            <ul>
                <li><a href="#">Academic Registry Policy</a></li>
                <li><a href="#">Campus IT Helpdesk</a></li>
                <li><a href="#">Portal Security Auditing</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <span>Student Result Management System © 2026. All rights reserved.</span>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>