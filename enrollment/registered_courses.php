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

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['name'] ?? 'Student';

/* ==========================================================================
   FETCH ALL APPROVED STUDENT ENROLLMENTS
   ========================================================================== */
$stmt = $conn->prepare("
    SELECT c.course_code, c.course_title, c.credit_unit, e.session
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.student_id = ?
    ORDER BY c.course_code ASC
");

$stmt->execute([$student_id]);
$courses = $stmt->fetchAll();

/* ==========================================================================
   CREDIT LOAD TOTAL METRIC CALCULATION
   ========================================================================== */
$totalUnits = 0;
foreach ($courses as $c) {
    $totalUnits += $c['credit_unit'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Registered Courses | StudentPortal</title>

<!-- GOOGLE FONTS HUB -->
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

/* PAGE INTRO HEADER BLOCK */
.page-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 30px;
    gap: 20px;
}

@media (max-width: 640px) {
    .page-header-flex { flex-direction: column; align-items: flex-start; }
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

/* BUTTON CONTROLS DECK */
.btn-print-action {
    background: #ffffff;
    color: #334155;
    border: 1px solid #cbd5e1;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.btn-print-action:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
}

/* PREMIUM TABLE CARD ENVELOPE */
.table-card-wrapper {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    margin-bottom: 30px;
}

.scrollable-table-holder {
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
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background-color: #f8fafc;
}

/* CUSTOM INTERFACE BADGES */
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

.badge-session {
    background: #fbf7ee;
    color: #b45309;
    border: 1px solid #fef3c7;
    font-weight: 500;
    font-size: 0.85rem;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-block;
}

/* TOTAL LOAD PERFORMANCE BOX */
.credit-total-summary-card {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    padding: 20px 24px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 400px;
    margin-left: auto;
}

.credit-total-summary-card span.label-text {
    font-size: 0.9rem;
    font-weight: 600;
    color: #0369a1;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.credit-total-summary-card span.numeric-val {
    font-size: 1.6rem;
    font-weight: 800;
    color: #0369a1;
}

/* EMPTY STATE BOX */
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

/* CRISP PHYSICAL PRINT ENGINE SETTINGS */
@media print {
    header.main-navbar,
    footer.main-footer,
    .btn-print-action {
        display: none !important;
    }

    body {
        background: #ffffff !important;
        color: #000000 !important;
    }

    .container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .table-card-wrapper {
        border: 1px solid #000000 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    th {
        background: #f1f5f9 !important;
        color: #000000 !important;
        border-bottom: 2px solid #000000 !important;
    }

    td {
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .credit-total-summary-card {
        background: transparent !important;
        border: 2px solid #000000 !important;
        color: #000000 !important;
    }

    .credit-total-summary-card span.label-text,
    .credit-total-summary-card span.numeric-val {
        color: #000000 !important;
    }
}
</style>
</head>
<body>

<!-- UNIFIED TOP HEADER NAVBAR -->
<header class="main-navbar">
    <div class="nav-brand">
        <h1>StudentPortal</h1>
    </div>
    <div class="nav-menu">
        <a href="../student/dashboard.php">Dashboard</a>
        <a href="course_list.php">Available Courses</a>
        <a href="register_course.php">Enroll</a>
        <a href="registered_courses.php" class="active">My Courses</a>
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

<!-- MAIN APP BODY -->
<div class="container">

    <div class="page-header-flex">
        <div class="page-header-box">
            <h2>My Registered Courses</h2>
            <p>Official ledger of active academic module endorsements linked to your registration signature block</p>
        </div>
        <button class="btn-print-action" onclick="window.print()">
            Print Course Slip
        </button>
    </div>

    <?php if (count($courses) > 0): ?>
    <div class="table-card-wrapper">
        <div class="scrollable-table-holder">
            <table>
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th style="width: 140px;">Credit Value</th>
                        <th style="width: 160px; text-align: right;">Academic Session</th>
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
                            <span class="badge-session"><?= htmlspecialchars($c['session']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CREDIT AGGREGATION BLOCK -->
    <div class="credit-total-summary-card">
        <span class="label-text">Total Semester Load</span>
        <span class="numeric-val"><?= $totalUnits ?> Units</span>
    </div>

    <?php else: ?>
        <div class="empty-state-card">
            <p>You have not executed course enrollment allocations on your profile ledger for this session tier yet.</p>
        </div>
    <?php endif; ?>

</div>

<!-- COMPREHENSIVE FOOTER -->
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
                <li><a href="course_list.php">Course Directory Catalog</a></li>
                <li><a href="register_course.php">Enroll Modules</a></li>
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