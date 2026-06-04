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
   DATA DISCOVERY QUERIES
   ========================================================================== */
$lecturers = $conn->query("SELECT * FROM lecturers ORDER BY full_name ASC")->fetchAll();
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();

/* ==========================================================================
   TRANSACTION PROCESSING ENGINE
   ========================================================================== */
if (isset($_POST['assign'])) {
    $course_id = $_POST['course_id'];
    $lecturer_id = $_POST['lecturer_id'];

    $stmt = $conn->prepare("UPDATE courses SET lecturer_id = ? WHERE id = ?");
    $stmt->execute([$lecturer_id, $course_id]);

    $success = "Assignment Verified: The selected faculty lecturer has been successfully bound to the core curriculum module.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assign Lecturer | PortalEngine</title>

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
    max-width: 550px;
    margin: 60px auto;
    flex: 1;
}

/* PAGE INTRO HEADER */
.page-header-box {
    margin-bottom: 25px;
    text-align: center;
}

.page-header-box h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
}

.page-header-box p {
    color: #64748b;
    font-size: 0.9rem;
    margin-top: 4px;
}

/* SEMANTIC STATUS SYSTEM ALERTS */
.alert-banner {
    padding: 14px 18px;
    font-size: 0.9rem;
    font-weight: 500;
    border-radius: 8px;
    margin-bottom: 25px;
    text-align: left;
}
.alert-success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}

/* PREMIUM CONFIGURATION CONTAINER CARD */
.form-wrapper-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    padding: 35px;
}

/* FORM LAYOUT ELEMENT SPACING */
.form-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
    letter-spacing: 0.05em;
}

select.dropdown-control {
    width: 100%;
    padding: 12px;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #1e293b;
    outline: none;
    transition: all 0.15s ease;
    cursor: pointer;
}

select.dropdown-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* ACTION SUBMISSION ENGINE BUTTON */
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
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

button.btn-submit-action:hover {
    background: #1d4ed8;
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
        <a href="assign_lecturer.php" class="active">Assignments</a>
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
        <h2>Assign Lecturer to Course</h2>
        <p>Grant module evaluation privileges by establishing an explicit link between a faculty member and a curriculum code</p>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert-banner alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <div class="form-wrapper-card">
        <form method="POST">

            <div class="form-group">
                <label for="course_id">Curriculum Course Module</label>
                <select name="course_id" id="course_id" class="dropdown-control" required>
                    <option value="">-- Select Active Target Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['course_code']) ?> &mdash; <?= htmlspecialchars($c['course_title'] ?? 'Untitled Course Module') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="lecturer_id">Faculty Instructor</label>
                <select name="lecturer_id" id="lecturer_id" class="dropdown-control" required>
                    <option value="">-- Select Faculty Academic Personnel --</option>
                    <?php foreach ($lecturers as $l): ?>
                        <option value="<?= $l['id'] ?>">
                            <?= htmlspecialchars($l['full_name']) ?> (<?= htmlspecialchars($l['department'] ?? 'Faculty Staff') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="assign" class="btn-submit-action">
                Authorize Assignment Privilege
            </button>

        </form>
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