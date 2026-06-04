<?php
// 1. ERROR REPORTING ENGINE (Keeps development transparent and safe)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../includes/role_guard.php');
requireRole('lecturer');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$lecturer_name = $_SESSION['name'] ?? 'Lecturer';

$resultText = "";
$scoreValue = "";
$badgeColor = "";

if (isset($_POST['calc'])) {
    $score = intval($_POST['score']);
    $scoreValue = $score;

    if ($score >= 70) {
        $resultText = "Grade: A | GP: 5";
        $badgeColor = "success";
    } elseif ($score >= 60) {
        $resultText = "Grade: B | GP: 4";
        $badgeColor = "info";
    } elseif ($score >= 50) {
        $resultText = "Grade: C | GP: 3";
        $badgeColor = "warning";
    } elseif ($score >= 45) {
        $resultText = "Grade: D | GP: 2";
        $badgeColor = "warning";
    } elseif ($score >= 40) {
        $resultText = "Grade: E | GP: 1";
        $badgeColor = "warning";
    } else {
        $resultText = "Grade: F | GP: 0";
        $badgeColor = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grade Calculator | FacultyPortal</title>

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

/* CONTAINER & CARD LAYOUT */
.container {
    width: 90%;
    max-width: 480px;
    margin: 60px auto;
    flex: 1;
}

.card {
    background: #ffffff;
    padding: 35px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
}

.card h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
    text-align: center;
    letter-spacing: -0.02em;
}

.card p.subtitle {
    color: #64748b;
    font-size: 0.9rem;
    text-align: center;
    margin-bottom: 25px;
}

/* FORM ELEMENTS */
label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 6px;
}

input[type="number"] {
    width: 100%;
    padding: 11px 14px;
    margin-bottom: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #1e293b;
    outline: none;
    transition: all 0.2s ease;
}

input[type="number"]:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
}

button.btn-submit {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.95rem;
    font-weight: 600;
    transition: background 0.15s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

button.btn-submit:hover {
    background: #1d4ed8;
}

/* VISUAL GRADE BANNER RESPONSE */
.result-banner {
    margin-top: 25px;
    padding: 14px 16px;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    text-align: center;
}
.banner-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
.banner-info { background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
.banner-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.banner-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }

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
        <h1>FacultyPortal</h1>
    </div>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="my_courses.php">My Courses</a>
        <a href="enter_results.php">Enter Results</a>
        <a href="edit_result.php">Edit Results</a>
        <a href="grade_calculator.php" class="active">Calculator</a>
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
    <div class="card">
        <h2>Calculation Matrix</h2>
        <p class="subtitle">Quick evaluation utility tool for verifying grade weight tiers</p>

        <form method="POST">
            <label for="score">Total Cumulative Score</label>
            <input 
                type="number" 
                name="score" 
                min="0"
                max="100"
                placeholder="Enter Raw Score (0 - 100)"
                value="<?= htmlspecialchars($scoreValue) ?>"
                required
            >

            <button type="submit" name="calc" class="btn-submit">
                Execute Tier Calculation
            </button>
        </form>

        <?php if($resultText): ?>
            <div class="result-banner banner-<?= $badgeColor ?>">
                <?= $resultText ?>
            </div>
        <?php endif; ?>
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
                <li><a href="enter_results.php">Enter Grade Sheet</a></li>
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