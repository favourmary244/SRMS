<?php
require_once('../includes/role_guard.php');
requireRole('lecturer');

include('../config/db.php');

// Crucial UX Fix: Ensure session is started before displaying user details
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$lecturer_name = $_SESSION['name'] ?? 'Lecturer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lecturer Dashboard | FacultyPortal</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* GLOBAL & RESET */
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
    background: #0f172a; /* Sleek Deep Slate Blue/Dark */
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
    color: #38bdf8; /* Accent light blue */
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

/* Special styling for logout button */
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

/* CONTAINER & LAYOUT */
.container {
    width: 90%;
    max-width: 1200px;
    margin: 40px auto;
    flex: 1;
}

/* WELCOME BANNER */
.welcome-banner {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: #ffffff;
    padding: 40px;
    border-radius: 16px;
    margin-bottom: 40px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
}

.welcome-banner h2 {
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
}

.welcome-banner p {
    color: #94a3b8;
    font-size: 1.05rem;
}

/* DASHBOARD CARDS GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
}

/* Whole card becomes a single actionable item */
.card-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.card {
    background: #ffffff;
    padding: 30px 24px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    text-align: center;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.card h3 {
    color: #0f172a;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.card p {
    color: #64748b;
    font-size: 0.9rem;
    font-weight: 400;
    margin-bottom: 20px;
}

.card .action-label {
    display: inline-block;
    color: #2563eb;
    font-size: 0.85rem;
    font-weight: 600;
    transition: transform 0.2s ease;
}

/* Hover Interactive Mechanics */
.card-link:hover .card {
    transform: translateY(-4px);
    border-color: #38bdf8;
    box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
}

.card-link:hover .action-label {
    transform: translateX(4px);
    color: #1d4ed8;
}

/* MODERN MULTI-COLUMN FOOTER */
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
    padding: 50px 0 40px 0;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 40px;
}

@media (max-width: 768px) {
    .footer-top {
        grid-template-columns: 1fr;
        gap: 30px;
    }
}

.footer-col h4 {
    color: #f8fafc;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 20px;
}

.footer-col p {
    line-height: 1.6;
    max-width: 400px;
}

.footer-col ul {
    list-style: none;
}

.footer-col ul li {
    margin-bottom: 12px;
}

.footer-col ul li a {
    color: #94a3b8;
    text-decoration: none;
    transition: color 0.15s ease;
}

.footer-col ul li a:hover {
    color: #38bdf8;
}

.footer-bottom {
    border-top: 1px solid #1e293b;
    padding: 25px 0;
}

.footer-bottom-container {
    max-width: 1200px;
    width: 90%;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.footer-bottom-links a {
    color: #64748b;
    text-decoration: none;
    margin-left: 24px;
    transition: color 0.15s ease;
}

.footer-bottom-links a:hover {
    color: #cbd5e1;
}
</style>

</head>
<body>

<header class="main-navbar">
    <div class="nav-brand">
        <h1>FacultyPortal</h1>
    </div>
    
    <div class="nav-menu">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="my_courses.php">My Courses</a>
        <a href="enter_results.php">Enter Results</a>
        <a href="edit_results.php">Edit Results</a>
        <a href="grade_calculator.php">Grade Calculator</a>
        <a href="../logout.php" class="logout-link">Logout</a>
        
        <div class="user-profile">
            <div class="user-avatar">
                <?= strtoupper(substr($lecturer_name, 0, 2)) ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($lecturer_name) ?></span>
                <span class="user-role">Lecturer</span>
            </div>
        </div>
    </div>
</header>

<div class="container">

    <div class="welcome-banner">
        <h2>Welcome back, <?= htmlspecialchars($lecturer_name) ?>!</h2>
        <p>Manage your academic courses, evaluate assignments, and track grades securely from your command center.</p>
    </div>

    <div class="grid">

        <a href="my_courses.php" class="card-link">
            <div class="card">
                <div>
                    <h3>My Courses</h3>
                    <p>View allocated classes, student rosters, and curriculum tracks.</p>
                </div>
                <span class="action-label">View Courses &rarr;</span>
            </div>
        </a>

        <a href="enter_results.php" class="card-link">
            <div class="card">
                <div>
                    <h3>Enter Results</h3>
                    <p>Input CA scores and end-of-semester exam marks directly.</p>
                </div>
                <span class="action-label">Input Scores &rarr;</span>
            </div>
        </a>

        <a href="edit_results.php" class="card-link">
            <div class="card">
                <div>
                    <h3>Edit Results</h3>
                    <p>Modify existing records and view formal update history logs.</p>
                </div>
                <span class="action-label">Modify Records &rarr;</span>
            </div>
        </a>

        <a href="grade_calculator.php" class="card-link">
            <div class="card">
                <div>
                    <h3>Grade Calculator</h3>
                    <p>Compute dynamic letter grades and GPA thresholds seamlessly.</p>
                </div>
                <span class="action-label">Compute Grades &rarr;</span>
            </div>
        </a>

    </div>
</div>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h4>Faculty Portal</h4>
            <p>An integrated administrative ecosystem tailored for academic staff to manage evaluations, finalize course marks, and optimize student performance metrics securely.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Shortcuts</h4>
            <ul>
                <li><a href="dashboard.php">Dashboard Home</a></li>
                <li><a href="my_courses.php">Course Allotments</a></li>
                <li><a href="grade_calculator.php">Calculation Matrix</a></li>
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