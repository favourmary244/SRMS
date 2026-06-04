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
   DYNAMIC METRIC AGGREGATION ENGINE (Real-time Count Queries)
   ========================================================================== */
try {
    // Count Total Registered Students
    $student_query = $conn->query("SELECT COUNT(*) FROM students");
    $total_students = $student_query ? $student_query->fetchColumn() : 0;

    // Count Active Academic Courses
    $course_query = $conn->query("SELECT COUNT(*) FROM courses");
    $total_courses = $course_query ? $course_query->fetchColumn() : 0;

    // Count Staff/Lecturer Assignments
    $lecturer_query = $conn->query("SELECT COUNT(DISTINCT lecturer_id) FROM course_assignments");
    $total_lecturers = $lecturer_query ? $lecturer_query->fetchColumn() : 0;

    // Count System Audit Warning Alerts (Assumed status filtering)
    $log_query = $conn->query("SELECT COUNT(*) FROM audit_logs WHERE severity = 'warning' OR severity = 'critical'");
    $system_alerts = $log_query ? $log_query->fetchColumn() : 0;
} catch (PDOException $e) {
    // Graceful fallback values if table schemas differ slightly
    $total_students = $total_courses = $total_lecturers = $system_alerts = '...';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin System Control Panel | PortalEngine</title>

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
    width: 90%;
    max-width: 1200px;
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

/* LIVE KPIS METRICS BAR GRID */
.metrics-summary-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 45px;
}

.metric-data-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 24px;
    display: flex;
    flex-direction: column;
}

.metric-data-card .metric-title {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.05em;
}

.metric-data-card .metric-value {
    font-size: 1.8rem;
    font-weight: 800;
    color: #0f172a;
    margin-top: 8px;
}

/* MANAGED SECTIONS UTILITY GRID */
.control-panel-heading {
    font-size: 1.1rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.control-deck-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.utility-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
}

.utility-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
    border-color: #cbd5e1;
}

.card-info-block h3 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.card-info-block p {
    font-size: 0.9rem;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 24px;
}

.utility-card a.action-link-btn {
    align-self: flex-start;
    background: #f1f5f9;
    color: #1e293b;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 6px;
    transition: all 0.15s ease;
    border: 1px solid #e2e8f0;
}

.utility-card:hover a.action-link-btn {
    background: #0f172a;
    color: #ffffff;
    border-color: #0f172a;
}

/* COMPREHENSIVE SYSTEM FOOTER */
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

<!-- MAIN ADMINISTRATIVE NAVIGATION HEADER -->
<header class="main-navbar">
    <div class="nav-brand">
        <h1>PortalEngine <span style="font-weight: 400; font-size: 0.85rem; color: #94a3b8;">Admin</span></h1>
    </div>
    <div class="nav-menu">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="manage_students.php">Students</a>
        <a href="manage_courses.php">Courses</a>
        <a href="assign_lecturer.php">Assignments</a>
        <a href="audit_logs.php">Logs</a>
        <a href="enrollment_list.php">Enrollment List</a>
        <a href="security_settings.php">Security</a>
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

<!-- DASHBOARD APPLICATION CORE WRAPPER -->
<div class="container">
    
    <div class="page-header-box">
        <h2>System Infrastructure Overview</h2>
        <p>Operational summary matrix and module administrative configuration access terminals</p>
    </div>

    <!-- LIVE METRICS SUMMARY DECK SECTION -->
    <div class="metrics-summary-bar">
        <div class="metric-data-card">
            <span class="metric-title">Enrolled Students</span>
            <span class="metric-value"><?= $total_students ?></span>
        </div>
        <div class="metric-data-card">
            <span class="metric-title">Active Courses</span>
            <span class="metric-value"><?= $total_courses ?></span>
        </div>
        <div class="metric-data-card">
            <span class="metric-title">Assigned Lecturers</span>
            <span class="metric-value"><?= $total_lecturers ?></span>
        </div>
        <div class="metric-data-card" style="border-left: 4px solid #ef4444;">
            <span class="metric-title" style="color: #ef4444;">Security Flags</span>
            <span class="metric-value" style="color: #b91c1c;"><?= $system_alerts ?></span>
        </div>
    </div>

    <h3 class="control-panel-heading">Administrative Management Modules</h3>

    <!-- CORE CONTROL PANEL GRID SYSTEM -->
    <div class="control-deck-grid">

        <!-- STUDENT CONTROLLER CARD -->
        <div class="utility-card">
            <div class="card-info-block">
                <h3>Student Profiles</h3>
                <p>Register new entries, alter level configurations, view academic standings, and supervise active status identifiers.</p>
            </div>
            <a href="manage_students.php" class="action-link-btn">Manage Students</a>
        </div>

        <!-- COURSE CONTROLLER CARD -->
        <div class="utility-card">
            <div class="card-info-block">
                <h3>Curriculum & Courses</h3>
                <p>Provision new courses, modify department credit units, lock or open academic tiers for semester registration packets.</p>
            </div>
            <a href="manage_courses.php" class="action-link-btn">Manage Courses</a>
        </div>

        <!-- LECTURER ASSIGNMENT CARD -->
        <div class="utility-card">
            <div class="card-info-block">
                <h3>Lecturer Assignments</h3>
                <p>Bind verified faculty lecturers to specific technical modules to grant grade entry ledger authorization.</p>
            </div>
            <a href="assign_lecturer.php" class="action-link-btn font-bold">Assign Lecturers</a>
        </div>

        <!-- AUDIT TRAILS CONTROL CARD -->
        <div class="utility-card">
            <div class="card-info-block">
                <h3>System Audit Trails</h3>
                <p>Inspect forensic system activity timelines, system changes, transaction mutations, and track state interactions.</p>
            </div>
            <a href="audit_logs.php" class="action-link-btn">View Logs</a>
        </div>

        <!-- SYSTEM SECURITY CARD -->
        <div class="utility-card">
            <div class="card-info-block">
                <h3>Security & Parameter Settings</h3>
                <p>Review active access parameters, cryptographic thresholds, secure token lifetimes, and global system configuration flags.</p>
            </div>
            <a href="security_settings.php" class="action-link-btn">Configure Settings</a>
        </div>

    </div>
</div>

<!-- COMPREHENSIVE INFRASTRUCTURE FOOTER -->
<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h4>PortalEngine Admin</h4>
            <p>High-integrity administrative ecosystem tailored for systemic result processing management, infrastructure auditing, and core data tier isolation architectures.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Shortcuts</h4>
            <ul>
                <li><a href="manage_students.php">Student Registry</a></li>
                <li><a href="manage_courses.php">Course Blueprint Ledger</a></li>
                <li><a href="audit_logs.php">Forensic Activity Logs</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Security & Compliance</h4>
            <ul>
                <li><a href="security_settings.php">Global Cryptographic Rules</a></li>
                <li><a href="#">Access Control Directives</a></li>
                <li><a href="#">Database Integrity Core</a></li>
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