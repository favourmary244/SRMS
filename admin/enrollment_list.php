<?php
// 1. ERROR REPORTING ENGINE (Keeps development transparent and safe)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../includes/role_guard.php');
requireRole('admin');

include('../config/db.php');

$admin_name = $_SESSION['name'] ?? 'Administrator';

/* ==========================================================================
   ENROLLMENT RELATION LEDGER DISCOVERY ENGINE
   ========================================================================== */
try {
    $stmt = $conn->query("
        SELECT 
            e.id,
            s.full_name AS student_name,
            s.matric_number,
            c.course_code,
            c.course_title,
            c.credit_unit,
            e.session
        FROM enrollments e
        JOIN students s ON e.student_id = s.id
        JOIN courses c ON e.course_id = c.id
        ORDER BY e.id DESC
    ");
    $enrollments = $stmt ? $stmt->fetchAll() : [];
    
    // Compute quick dashboard analytics for the top meta bar
    $total_enrollments = count($enrollments);
} catch (PDOException $e) {
    $enrollments = [];
    $total_enrollments = 0;
    $error_message = "Enrollment Registry Ledger Sync Interrupted: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Enrollment Registry | PortalEngine</title>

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
    background: #e2e8f0;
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
    color: #38bdf8;
}

/* CONTAINER ARCHITECTURE */
.container {
    width: 95%;
    max-width: 1300px;
    margin: 50px auto;
    flex: 1;
}

/* PAGE INTRO HEADER */
.page-header-box {
    margin-bottom: 35px;
}

.page-header-box h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
}

.page-header-box p {
    color: #64748b;
    font-size: 1rem;
    margin-top: 4px;
}

/* SEMANTIC ERROR ALERTS */
.error-banner {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fee2e2;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 0.9rem;
}

/* INTERACTIVE SUMMARY CAPTION BAR */
.ledger-filter-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-bottom: none;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.ledger-title {
    font-size: 0.95rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
    letter-spacing: 0.025em;
}

.system-tag-indicator {
    font-size: 0.8rem;
    background: #f1f5f9;
    color: #334155;
    padding: 6px 14px;
    border-radius: 50px;
    font-weight: 600;
}

.system-tag-indicator span {
    color: #2563eb;
    font-weight: 700;
}

/* REGISTRY DATA TABLE PLATFORM */
.table-scroll-container {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    overflow-x: auto;
}

table.audit-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 0.9rem;
}

table.audit-table th {
    background: #f8fafc;
    color: #64748b;
    font-weight: 600;
    padding: 16px 24px;
    border-bottom: 1px solid #e2e8f0;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
}

table.audit-table td {
    padding: 16px 24px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    vertical-align: middle;
    white-space: nowrap;
}

table.audit-table tr:last-child td {
    border-bottom: none;
}

table.audit-table tr:hover td {
    background: #f8fafc;
}

/* METADATA VISUAL CHIPS */
.badge-id {
    font-size: 0.8rem;
    color: #94a3b8;
    font-weight: 500;
}

.text-bold-primary {
    font-weight: 600;
    color: #0f172a;
}

.badge-matric {
    font-family: monospace;
    font-size: 0.85rem;
    background: #f0fdf4;
    color: #166534;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 600;
    border: 1px solid #bbf7d0;
}

.badge-course {
    font-family: monospace;
    font-size: 0.85rem;
    background: #eff6ff;
    color: #1e40af;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 600;
    border: 1px solid #bfdbfe;
}

.cell-title-string {
    white-space: normal !important;
    max-width: 280px;
    line-height: 1.4;
    color: #475569;
}

.badge-unit {
    background: #f1f5f9;
    color: #334155;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.8rem;
    border: 1px solid #e2e8f0;
}

.text-session-stamp {
    font-variant-numeric: tabular-nums;
    font-weight: 500;
    color: #0f172a;
}

/* ISOLATED EMPTY STATUS PANEL */
.empty-registry-state {
    text-align: center;
    padding: 60px 40px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    color: #64748b;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
}

.empty-registry-state h3 {
    color: #0f172a;
    font-size: 1.1rem;
    margin-bottom: 6px;
}

/* COMPREHENSIVE INFRASTRUCTURE FOOTER */
footer.main-footer {
    background: #0f172a;
    color: #94a3b8;
    font-size: 0.85rem;
    margin-top: 100px;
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
        <h1>PortalEngine <span style="font-weight: 400; font-size: 0.85rem; color: #94a3b8;">Admin</span></h1>
    </div>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_students.php">Students</a>
        <a href="manage_courses.php">Courses</a>
        <a href="assign_lecturer.php">Assignments</a>
        <a href="enrollment_list.php" class="active">Enrollments</a>
        <a href="audit_logs.php">Logs</a>
        <a href="../logout.php" class="logout-link">Logout</a>
        
        <div class="user-profile">
            <div class="user-avatar">AD</div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($admin_name) ?></span>
                <span class="user-role">Super Admin</span>
            </div>
        </div>
    </div>
</header>

<div class="container">
    
    <div class="page-header-box">
        <h2>Student Enrollment Registry</h2>
        <p>Analyze verified historical and active student course mapping matrices across distinct semesters and academic cohorts.</p>
    </div>

    <?php if (isset($error_message)): ?>
        <div class="error-banner">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($enrollments)): ?>
        
        <div class="ledger-filter-bar">
            <span class="ledger-title">System Enrollment Ledger</span>
            <div class="system-tag-indicator">
                Total Registrations Logged: <span><?= $total_enrollments ?></span>
            </div>
        </div>

        <div class="table-scroll-container">
            <table class="audit-table">
                <thead>
                    <tr>
                        <th>Enrollment ID</th>
                        <th>Student Name</th>
                        <th>Matric Number</th>
                        <th>Course Code</th>
                        <th>Course Title Blueprint</th>
                        <th>Credit Unit</th>
                        <th>Academic Session</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enrollments as $e): ?>
                        <tr>
                            <td class="badge-id">#<?= htmlspecialchars($e['id']) ?></td>
                            <td class="text-bold-primary"><?= htmlspecialchars($e['student_name']) ?></td>
                            <td>
                                <span class="badge-matric"><?= htmlspecialchars($e['matric_number']) ?></span>
                            </td>
                            <td>
                                <span class="badge-course"><?= htmlspecialchars($e['course_code']) ?></span>
                            </td>
                            <td class="cell-title-string"><?= htmlspecialchars($e['course_title'] ?? 'N/A') ?></td>
                            <td>
                                <span class="badge-unit"><?= htmlspecialchars($e['credit_unit']) ?> Units</span>
                            </td>
                            <td class="text-session-stamp"><?= htmlspecialchars($e['session']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        
        <div class="empty-registry-state">
            <h3>No Records Discovered</h3>
            <p>The academic core data tiers haven't registered structural student-to-course link operations for this timeline entry sequence.</p>
        </div>

    <?php endif; ?>

</div>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h4>PortalEngine Admin</h4>
            <p>High-integrity administrative ecosystem tailored for systemic result processing management, infrastructure auditing, and core data tier isolation architectures.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Shortcuts</h4>
            <ul>
                <li><a href="dashboard.php">Control Dashboard</a></li>
                <li><a href="manage_courses.php">Course Blueprint Ledger</a></li>
                <li><a href="manage_students.php">Student Registry Panel</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Security & Compliance</h4>
            <ul>
                <li><a href="#">Access Control Directives</a></li>
                <li><a href="#">Database Integrity Core</a></li>
                <li><a href="#">Privilege Audit Engine</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <span>Student Result Management System © 2026. Data Tier Isolated.</span>
            <div class="footer-bottom-links">
                <a href="#">Privacy Protocol</a>
                <a href="#">Terms of Infrastructure</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>