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

/* ==========================================================================
   FETCH STUDENT METADATA SECURELY
   ========================================================================== */
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

$name = $student['full_name'] ?? ($_SESSION['name'] ?? 'Student');
$matric = $student['matric_number'] ?? 'N/A';
$level = $student['level'] ?? 'N/A';
$department = $student['department'] ?? 'N/A';

$session = "2025 / 2026";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | StudentPortal</title>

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
    max-width: 1100px;
    margin: 40px auto;
    flex: 1;
}

/* INSTITUTION OVERVIEW BANNER */
.school-header-banner {
    background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
    color: #ffffff;
    padding: 30px 40px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(30, 58, 138, 0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.school-title h2 {
    font-size: 1.6rem;
    font-weight: 700;
    letter-spacing: -0.025em;
}

.school-title p {
    color: #93c5fd;
    font-size: 0.95rem;
    margin-top: 4px;
}

.session-badge {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #f8fafc;
}

/* STUDENT BIO GRID PROFILE CARD */
.profile-card-grid {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.profile-field-box {
    background: #f8fafc;
    padding: 16px;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
}

.profile-field-box h4 {
    color: #64748b;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 6px;
}

.profile-field-box p {
    color: #0f172a;
    font-size: 1rem;
    font-weight: 600;
}

/* SECTION LABELS */
.section-headline {
    margin-bottom: 20px;
}

.section-headline h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
}

.section-headline p {
    color: #64748b;
    font-size: 0.9rem;
}

/* PORTAL UTILITY GRID */
.portal-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
}

.utility-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    text-align: left;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.2s ease;
}

.utility-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    border-color: #cbd5e1;
}

.utility-card h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 8px;
}

.utility-card p {
    color: #64748b;
    font-size: 0.85rem;
    line-height: 1.5;
    margin-bottom: 20px;
    flex: 1;
}

.utility-card a {
    display: block;
    text-align: center;
    text-decoration: none;
    background: #2563eb;
    color: #ffffff;
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    transition: background 0.15s ease;
}

.utility-card a:hover {
    background: #1d4ed8;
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
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="../enrollment/course_list.php">Courses</a>
        <a href="../enrollment/registered_courses.php">My Courses</a>
        <a href="result_slip.php">Result Slip</a>
        <a href="transcript.php">Transcript</a>
        <a href="../logout.php" class="logout-link">Logout</a>
        
        <div class="user-profile">
            <div class="user-avatar">
                <?= strtoupper(substr($name, 0, 2)) ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($name) ?></span>
                <span class="user-role">Student</span>
            </div>
        </div>
    </div>
</header>

<div class="container">

    <div class="school-header-banner">
        <div class="school-title">
            <h2>Federal University Oye-Ekiti</h2>
            <p>Integrated Academic Information Ecosystem</p>
        </div>
        <div class="session-badge">
            Academic Session: <?= htmlspecialchars($session) ?>
        </div>
    </div>

    <div class="profile-card-grid">
        <div class="profile-field-box">
            <h4>Full Name</h4>
            <p><?= htmlspecialchars($name) ?></p>
        </div>
        <div class="profile-field-box">
            <h4>Matric Number</h4>
            <p><?= htmlspecialchars($matric) ?></p>
        </div>
        <div class="profile-field-box">
            <h4>Current Level</h4>
            <p><?= htmlspecialchars($level) ?> Level</p>
        </div>
        <div class="profile-field-box">
            <h4>Department</h4>
            <p><?= htmlspecialchars($department) ?></p>
        </div>
    </div>

    <div class="section-headline">
        <h3>Academic Action Panels</h3>
        <p>Review current registrations, view statement of results, or enroll in classes</p>
    </div>

    <div class="portal-grid">
        <div class="utility-card">
            <div>
                <h3>Registered Courses</h3>
                <p>Verify all academic courses formally approved for your profile for the ongoing semester timeline.</p>
            </div>
            <a href="../enrollment/registered_courses.php">View Course List</a>
        </div>

        <div class="utility-card">
            <div>
                <h3>Result Slip</h3>
                <p>Access your computed single-semester breakdown records and grades confirmed by the registry board.</p>
            </div>
            <a href="result_slip.php">View Result Slip</a>
        </div>

        <div class="utility-card">
            <div>
                <h3>Course Enrollment</h3>
                <p>Register new courses or change elective options before the scheduled portal closure deadline.</p>
            </div>
            <a href="../enrollment/register_course.php">Enroll Now</a>
        </div>

        <div class="utility-card">
            <div>
                <h3>Academic Transcript</h3>
                <p>Download or inspect your multi-semester cumulative grading sheet showing continuous GP summary benchmarks.</p>
            </div>
            <a href="transcript.php">View Full Transcript</a>
        </div>
    </div>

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
                <li><a href="../enrollment/course_list.php">Course Directory</a></li>
                <li><a href="../enrollment/register_course.php">Register Electives</a></li>
                <li><a href="result_slip.php">Semester Statements</a></li>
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