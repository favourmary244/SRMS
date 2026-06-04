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

include('../includes/functions.php');
include('../config/db.php');

$admin_name = $_SESSION['name'] ?? 'Administrator';

/* ==========================================================================
   TRANSACTION PROCESSING ENGINE
   ========================================================================== */
if (isset($_POST['add_course'])) {
    $code  = strtoupper(cleanInput($_POST['course_code']));
    $title = cleanInput($_POST['course_title']);
    $unit  = intval(cleanInput($_POST['credit_unit']));
    $level = strtoupper(cleanInput($_POST['level']));

    try {
        $stmt = $conn->prepare("
            INSERT INTO courses 
            (course_code, course_title, credit_unit, level) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$code, $title, $unit, $level]);
        $success = "Configuration Verified: Course module [$code] has been committed to the curriculum engine.";
    } catch (PDOException $e) {
        $error_message = "Database Commit Refused: " . $e->getMessage();
    }
}

/* ==========================================================================
   DATA DISCOVERY ENGINE
   ========================================================================== */
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Course Ledger | PortalEngine</title>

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
    max-width: 1400px;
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

/* SEMANTIC STATUS SYSTEM ALERTS */
.alert-banner {
    padding: 14px 18px;
    font-size: 0.9rem;
    font-weight: 500;
    border-radius: 8px;
    margin-bottom: 25px;
}
.alert-success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}
.alert-danger {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fee2e2;
}

/* TWO-COLUMN SPLIT GRID WORKSPACE */
.workspace-grid {
    display: grid;
    grid-template-columns: 400px 1fr;
    gap: 30px;
    align-items: start;
}

@media (max-width: 1024px) {
    .workspace-grid {
        grid-template-columns: 1fr;
    }
}

/* PREMIUM FORM CONFIGURATION CARD */
.form-wrapper-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
    padding: 30px;
}

.form-wrapper-card h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    margin-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 12px;
}

.form-group {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
    letter-spacing: 0.05em;
}

input.input-field-control {
    width: 100%;
    padding: 12px;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #1e293b;
    outline: none;
    transition: all 0.15s ease;
}

input.input-field-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

button.btn-submit-action {
    width: 100%;
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 14px;
    border-radius: 6px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
    margin-top: 10px;
}

button.btn-submit-action:hover {
    background: #1d4ed8;
}

/* TABLE CARD LEDGER ASSEMBLY */
.ledger-container-wrapper {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    overflow: hidden;
}

.ledger-header-panel {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ledger-header-panel h3 {
    font-size: 0.95rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
    letter-spacing: 0.025em;
}

.system-tag-count {
    font-size: 0.75rem;
    background: #f1f5f9;
    color: #475569;
    padding: 4px 10px;
    border-radius: 50px;
    font-weight: 600;
}

.table-scroll-container {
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

/* METADATA CHIPS FOR COLUMNS */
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

.text-bold-title {
    font-weight: 600;
    color: #0f172a;
    white-space: normal !important;
    max-width: 350px;
    line-height: 1.4;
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

.badge-level {
    background: #fef3c7;
    color: #b45309;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    border: 1px solid #fde68a;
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
        <a href="manage_courses.php" class="active">Courses</a>
        <a href="assign_lecturer.php">Assignments</a>
        <a href="enrollment_list.php">Enrollments</a>
        <a href="audit_logs.php">Logs</a>
        <a href="logout.php" class="logout-link">Logout</a>
        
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
        <h2>Course Blueprint Ledger</h2>
        <p>Provision structural course parameters, assign structural unit properties, and map operational levels across the framework tier.</p>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert-banner alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="alert-banner alert-danger">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <div class="workspace-grid">
        
        <div class="form-wrapper-card">
            <h3>Add Curriculum Module</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="course_code">Course System Code</label>
                    <input type="text" name="course_code" id="course_code" class="input-field-control" placeholder="e.g. CSC301" required>
                </div>

                <div class="form-group">
                    <label for="course_title">Course Academic Title</label>
                    <input type="text" name="course_title" id="course_title" class="input-field-control" placeholder="e.g. Object Oriented Programming" required>
                </div>

                <div class="form-group">
                    <label for="credit_unit">Assigned Credit Units</label>
                    <input type="number" name="credit_unit" id="credit_unit" min="1" max="6" class="input-field-control" placeholder="e.g. 3" required>
                </div>

                <div class="form-group">
                    <label for="level">Target Academic Level</label>
                    <input type="text" name="level" id="level" class="input-field-control" placeholder="e.g. 300L" required>
                </div>

                <button type="submit" name="add_course" class="btn-submit-action">
                    Commit Course Module
                </button>
            </form>
        </div>

        <div class="ledger-container-wrapper">
            <div class="ledger-header-panel">
                <h3>Active Blueprint Schema</h3>
                <span class="system-tag-count">Total Modules: <?= count($courses) ?></span>
            </div>
            
            <div class="table-scroll-container">
                <table class="audit-table">
                    <thead>
                        <tr>
                            <th>Module Code</th>
                            <th>Descriptive Course Title</th>
                            <th>Weight Matrix</th>
                            <th>Target Cohort</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $c): ?>
                                <tr>
                                    <td>
                                        <span class="badge-course"><?= htmlspecialchars($c['course_code']) ?></span>
                                    </td>
                                    <td class="text-bold-title"><?= htmlspecialchars($c['course_title'] ?? 'Untitled Configuration Module') ?></td>
                                    <td>
                                        <span class="badge-unit"><?= htmlspecialchars($c['credit_unit']) ?> Credit Units</span>
                                    </td>
                                    <td>
                                        <span class="badge-level"><?= htmlspecialchars($c['level']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b; padding: 40px;">
                                    No infrastructure courses compiled within this active database structure.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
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
                <li><a href="manage_students.php">Student Registry Panel</a></li>
                <li><a href="enrollment_list.php">Enrollment Registry Ledger</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Security & Compliance</h4>
            <ul>
                <li><a href="#">Access Control Directives</a></li>
                <li><a href="#">Database Integrity Core</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <span>Student Result Management System © 2026. Data Tier Isolated.</span>
        </div>
    </div>
</footer>

</body>
</html>