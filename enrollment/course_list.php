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

$student_level = $_SESSION['level'] ?? 'N/A';
$student_name = $_SESSION['name'] ?? 'Student';

// Fetch courses mapped specifically to the student's current operational level
$stmt = $conn->prepare("SELECT * FROM courses WHERE level = ? ORDER BY course_code ASC");
$stmt->execute([$student_level]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Courses | StudentPortal</title>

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

/* PAGE INTRODUCTION BANNER HEADER */
.page-header-box {
    margin-bottom: 30px;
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

/* CONTEXT BIO REFERENCE SUB-BAR */
.context-pill-bar {
    background: #ffffff;
    padding: 14px 20px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    margin-bottom: 25px;
    display: flex;
    gap: 25px;
    font-size: 0.9rem;
    color: #475569;
}

.context-pill-bar strong {
    color: #0f172a;
    font-weight: 600;
}

/* MODERN DATATABLE CONTAINER CARD */
.table-card-wrapper {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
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

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background-color: #f8fafc;
}

/* CUSTOM APP DECORATIVE BADGES */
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

.badge-level {
    background: #f0fdf4;
    color: #166534;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-block;
}

/* EMPTY GENERIC CONTEXT CONTAINER */
.empty-state-card {
    background: #ffffff;
    padding: 50px 30px;
    text-align: center;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.empty-state-card p.primary-msg {
    color: #334155;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 4px;
}

.empty-state-card p.secondary-msg {
    color: #94a3b8;
    font-size: 0.9rem;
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
        <a href="course_list.php" class="active">Available Courses</a>
        <a href="register_course.php">Enroll</a>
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
        <h2>Available Courses</h2>
        <p>Curriculum registry catalog containing available components explicitly configured for your level eligibility</p>
    </div>

    <div class="context-pill-bar">
        <span><strong>Student Account:</strong> <?= htmlspecialchars($student_name) ?></span>
        <span><strong>Target Tier:</strong> <?= htmlspecialchars($student_level) ?> Level</span>
    </div>

    <?php if(count($courses) > 0): ?>
    <div class="table-card-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Credit Unit</th>
                    <th style="text-align: right;">Academic Target</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td>
                        <span class="badge-code"><?= htmlspecialchars($c['course_code']) ?></span>
                    </td>
                    <td style="font-weight: 500; color: #1e293b;">
                        <?= htmlspecialchars($c['course_title']) ?>
                    </td>
                    <td>
                        <span class="badge-unit"><?= htmlspecialchars($c['credit_unit']) ?> Units</span>
                    </td>
                    <td style="text-align: right;">
                        <span class="badge-level"><?= htmlspecialchars($c['level']) ?> Level</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="empty-state-card">
            <p class="primary-msg">No active courses are currently available for your level.</p>
            <p class="secondary-msg">Please reach out to the curriculum registry panel if this conflicts with your ongoing registration schedule.</p>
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
                <li><a href="register_course.php">Course Enrollment</a></li>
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