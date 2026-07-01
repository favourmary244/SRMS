<?php
// 1. SECURITY & ROLE VALIDATION CORE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../includes/role_guard.php');
requireRole('admin');

$admin_name = $_SESSION['name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Global Cryptographic Rules & Security | PortalEngine</title>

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

/* SYSTEM NOTIFICATION BANNER */
.security-alert-bar {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1e40af;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 40px;
}

.security-alert-bar svg {
    color: #3b82f6;
    flex-shrink: 0;
}

/* PREMIUM GRID SYSTEM */
.security-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 25px;
}

/* LUXURY SECURITY METRIC CARDS */
.security-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.security-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
    border-color: #cbd5e1;
}

.card-top-context {
    margin-bottom: 24px;
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.icon-blue { background: #eff6ff; color: #2563eb; }
.icon-green { background: #f0fdf4; color: #16a34a; }
.icon-purple { background: #faf5ff; color: #9333ea; }
.icon-orange { background: #fff7ed; color: #ea580c; }

.security-card h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
    letter-spacing: -0.01em;
}

.security-card p {
    color: #64748b;
    font-size: 0.9rem;
    line-height: 1.55;
}

/* CONTEXTUAL STATE BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    width: fit-content;
}

.badge-active { background: #e0f2fe; color: #0369a1; }
.badge-monitored { background: #f0fdf4; color: #166534; }
.badge-enforced { background: #fef3c7; color: #b45309; }
.badge-isolated { background: #faf5ff; color: #6b21a8; }

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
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
        <a href="enrollment_list.php">Enrollments</a>
        <a href="audit_logs.php">Logs</a>
        <a href="security_settings.php" class="active">Security</a>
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
        <h2>Global Cryptographic Rules</h2>
        <p>Review system security status parameters, state token validation models, and cryptographic data protection directives.</p>
    </div>

    <div class="security-alert-bar">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Privileged Access Confirmed: Administrative credentials validated. Modifying platform settings impacts application isolation layers.</span>
    </div>

    <div class="security-grid">

        <div class="security-card">
            <div class="card-top-context">
                <div class="icon-wrapper icon-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Session Timeout Protection</h3>
                <p>Terminates inactive web tokens automatically after 15 minutes of idle state to minimize hijack vectors.</p>
            </div>
            <span class="status-badge badge-active">
                <span class="status-dot"></span>Active Token Layer
            </span>
        </div>

        <div class="security-card">
            <div class="card-top-context">
                <div class="icon-wrapper icon-green">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3>Live Footprint Auditing</h3>
                <p>Monitors login authentication transactions dynamically to immediately alert admins to anomalous threat footprints.</p>
            </div>
            <span class="status-badge badge-monitored">
                <span class="status-dot"></span>Monitored Live
            </span>
        </div>

        <div class="security-card">
            <div class="card-top-context">
                <div class="icon-wrapper icon-orange">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Password Complexity</h3>
                <p>Enforces comprehensive rules requiring structural symbols, numbers, upper-case flags, and minimum sequence lengths.</p>
            </div>
            <span class="status-badge badge-enforced">
                <span class="status-dot"></span>Enforced State
            </span>
        </div>

        <div class="security-card">
            <div class="card-top-context">
                <div class="icon-wrapper icon-purple">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Role Privilege Isolation</h3>
                <p>Isolates runtime controller rules using structural verification paths across Admin, Lecturer, and Student tokens.</p>
            </div>
            <span class="status-badge badge-isolated">
                <span class="status-dot"></span>Role Guard Isolated
            </span>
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
                <li><a href="manage_courses.php">Course Blueprint Ledger</a></li>
                <li><a href="manage_students.php">Student Registry Panel</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Security & Compliance</h4>
            <ul>
                <li><a href="#">Global Cryptographic Rules</a></li>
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