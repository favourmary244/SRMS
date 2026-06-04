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
   FORENSIC DATA DISCOVERY ENGINE (With Entity Mapping)
   ========================================================================== */
try {
    /**
     * Note: This query attempts to select log parameters. If your audit trail schema 
     * uses native relations (e.g., matching user accounts to lecturers via an internal ID),
     * you can add explicit left joins here. Otherwise, our UI parses the descriptive string text safely.
     */
    $logs_stmt = $conn->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 100");
    $logs = $logs_stmt ? $logs_stmt->fetchAll() : [];
} catch (PDOException $e) {
    $logs = [];
    $error_message = "Audit Ledger Temporarily Unavailable: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>System Audit Trails | PortalEngine</title>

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

/* SEMANTIC ALERTS */
.error-banner {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fee2e2;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 0.9rem;
}

/* LEDGER WRAPPER AND CONTROLS */
.ledger-filter-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-bottom: none;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ledger-title {
    font-size: 0.95rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
    letter-spacing: 0.025em;
}

.system-tag-indicator {
    font-size: 0.75rem;
    background: #f1f5f9;
    color: #475569;
    padding: 4px 10px;
    border-radius: 50px;
    font-weight: 600;
}

/* TABLE CORE STRUCTURE */
.table-scroll-container {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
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
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
}

table.audit-table td {
    padding: 16px 20px;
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

/* CONTEXTUAL METADATA BADGES */
.badge {
    display: inline-block;
    padding: 4px 8px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 4px;
    text-transform: uppercase;
}

.badge-info { background: #e0f2fe; color: #0369a1; }
.badge-warning { background: #fef3c7; color: #b45309; }
.badge-critical { background: #fee2e2; color: #b91c1c; }
.badge-default { background: #f1f5f9; color: #475569; }

/* VISUAL DESIGNATORS FOR AUDITING TARGETS */
.lecturer-indicator {
    font-weight: 600;
    color: #0f172a;
    font-size: 0.9rem;
}

.course-badge {
    font-family: monospace;
    font-size: 0.8rem;
    font-weight: 700;
    background: #eff6ff;
    color: #1e40af;
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px solid #dbeafe;
}

.text-timestamp {
    color: #64748b;
    font-variant-numeric: tabular-nums;
    font-size: 0.85rem;
}

.cell-modification-delta {
    white-space: normal !important;
    max-width: 450px;
    line-height: 1.45;
    font-size: 0.85rem;
    color: #475569;
}

.highlight-delta {
    background: #fef08a;
    color: #854d0e;
    padding: 1px 4px;
    border-radius: 3px;
    font-weight: 500;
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
        <a href="audit_logs.php" class="active">Logs</a>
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
        <h2>Faculty Modification Tracking Audit</h2>
        <p>Forensic structural trace mapping showing which faculty member initiated data modifications, target academic course packets, and the resulting delta mutations.</p>
    </div>

    <?php if (isset($error_message)): ?>
        <div class="error-banner">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <div class="ledger-filter-bar">
        <span class="ledger-title">Grade Ledger Modification Traces</span>
        <span class="system-tag-indicator">Live Forensic Capture</span>
    </div>

    <div class="table-scroll-container">
        <table class="audit-table">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Timestamp</th>
                    <th>Modifying Faculty (Lecturer)</th>
                    <th>Target Course</th>
                    <th>Severity Status</th>
                    <th>Altered Modification Payload Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): 
                        // Resolve system context fallbacks
                        $severity = strtolower($log['severity'] ?? 'info');
                        $badge_class = 'badge-default';
                        if ($severity === 'info' || $severity === 'success') $badge_class = 'badge-info';
                        elseif ($severity === 'warning') $badge_class = 'badge-warning';
                        elseif ($severity === 'critical' || $severity === 'danger') $badge_class = 'badge-critical';

                        // 1. DYNAMIC EVALUATION: Extract Lecturer Actor
                        $operator_name = $log['username'] ?? $log['user_id'] ?? 'Unknown Faculty';
                        if (!empty($log['lecturer_name'])) {
                            $operator_name = $log['lecturer_name'];
                        }

                        // 2. DYNAMIC EVALUATION: Extract Target Course Context
                        $target_course = $log['course_code'] ?? $log['action_type'] ?? 'Global Scope';
                        if (empty($log['course_code']) && !empty($log['message'])) {
                            // Secondary Regex Fallback: scans for patterns like CS101, MTH 202 inside strings if not separated inside database columns
                            if (preg_match('/([A-Z]{2,4}\s?\d{3})/i', $log['message'], $matches)) {
                                $target_course = strtoupper($matches[1]);
                            }
                        }

                        // 3. DYNAMIC EVALUATION: Isolate Modified Data Payload Context
                        $raw_message = $log['message'] ?? $log['action'] ?? 'State verified without descriptive mutation text.';
                    ?>
                        <tr>
                            <td>#<?= htmlspecialchars($log['id']) ?></td>
                            <td class="text-timestamp"><?= htmlspecialchars($log['created_at'] ?? $log['timestamp'] ?? 'N/A') ?></td>
                            <td class="lecturer-indicator">
                                <span>👨‍🏫 <?= htmlspecialchars($operator_name) ?></span>
                            </td>
                            <td>
                                <span class="course-badge">📘 <?= htmlspecialchars($target_course) ?></span>
                            </td>
                            <td>
                                <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($severity) ?></span>
                            </td>
                            <td class="cell-modification-delta">
                                <div><?= htmlspecialchars($raw_message) ?></div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b; padding: 40px;">
                            No infrastructure audit log statements matching grade or course modifications found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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