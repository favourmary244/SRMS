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
$student_level = $_SESSION['level'] ?? 'N/A';

/* ==========================================================================
   FETCH STUDENT METADATA SECURELY
   ========================================================================== */
$stu = $conn->prepare("SELECT matric_number, department FROM students WHERE id = ?");
$stu->execute([$student_id]);
$student = $stu->fetch();

$matric_number = $student['matric_number'] ?? 'N/A';
$department = $student['department'] ?? 'N/A';

/* ==========================================================================
   FETCH RESULTS RECORDS WITH RELEVANT RELATIONSHIPS
   ========================================================================== */
$stmt = $conn->prepare("
    SELECT 
        c.course_code,
        c.course_title,
        c.credit_unit,
        r.ca_score,
        r.exam_score,
        r.grade,
        r.grade_point
    FROM results r
    JOIN courses c ON r.course_id = c.id
    WHERE r.student_id = ?
    ORDER BY c.course_code ASC
");

$stmt->execute([$student_id]);
$results = $stmt->fetchAll();

/* ==========================================================================
   MATHEMATICAL SUMMARY METRICS EVALUATION
   ========================================================================== */
$total_marks = 0;
$total_units = 0;
$total_points = 0;

foreach ($results as $r) {
    $total_marks += ($r['ca_score'] + $r['exam_score']);
    $total_units += $r['credit_unit'];
    $total_points += ($r['credit_unit'] * $r['grade_point']);
}

$cgpa = ($total_units > 0) ? ($total_points / $total_units) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Official Result Slip | StudentPortal</title>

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

/* CONTAINER CONFIGURATION */
.container {
    width: 90%;
    max-width: 1000px;
    margin: 40px auto;
    flex: 1;
}

/* PREMIUM DOCUMENT CASING */
.result-envelope {
    background: #ffffff;
    padding: 40px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
}

/* HEADLINE INSTITUTION METRIC */
.institution-header {
    text-align: center;
    margin-bottom: 35px;
    border-bottom: 2px dashed #e2e8f0;
    padding-bottom: 25px;
}

.institution-header h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
}

.institution-header p.sub-title {
    color: #475569;
    font-size: 0.95rem;
    font-weight: 500;
    margin-top: 4px;
}

.institution-header .document-tag {
    display: inline-block;
    background: #f1f5f9;
    color: #334155;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 6px 16px;
    border-radius: 30px;
    margin-top: 12px;
}

/* BIO DATA OVERVIEW SUB-PANEL */
.bio-data-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    background: #f8fafc;
    padding: 20px 25px;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
    margin-bottom: 30px;
}

.bio-item p {
    font-size: 0.9rem;
    color: #475569;
    line-height: 1.6;
}

.bio-item p strong {
    color: #0f172a;
    font-weight: 600;
}

/* STATS METRIC GRID PANEL */
.metrics-summary-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

@media (max-width: 640px) {
    .metrics-summary-row { grid-template-columns: 1fr; gap: 15px; }
}

.metric-stat-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 16px;
    border-radius: 8px;
    text-align: center;
}

.metric-stat-box span.lbl {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
}

.metric-stat-box span.val {
    font-size: 1.4rem;
    font-weight: 700;
    color: #0f172a;
}

/* RESPONSIVE TABLE STRUCTURE */
.scrollable-table-holder {
    overflow-x: auto;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    margin-bottom: 35px;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 0.95rem;
}

th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 14px 20px;
    border-bottom: 1px solid #e2e8f0;
}

td {
    padding: 14px 20px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

tr:last-child td {
    border-bottom: none;
}

/* GRADE BADGES */
.badge-grade {
    font-weight: 700;
    font-size: 0.85rem;
    padding: 2px 8px;
    border-radius: 4px;
    display: inline-block;
}
.grade-pass { background: #dcfce7; color: #15803d; }
.grade-fail { background: #fee2e2; color: #b91c1c; }

/* REVISED CGPA BENCHMARK PANEL */
.cgpa-display-panel {
    max-width: 320px;
    margin: 0 auto;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.cgpa-display-panel h4 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #0369a1;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
}

.cgpa-display-panel .gpa-score {
    font-size: 2.2rem;
    font-weight: 800;
    color: #0369a1;
    letter-spacing: -0.03em;
}

/* PRINT ACTION ZONE */
.action-control-deck {
    text-align: center;
    margin-top: 35px;
}

.btn-print-action {
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 12px 30px;
    border-radius: 6px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.btn-print-action:hover {
    background: #1d4ed8;
}

/* EMPTY GENERIC CONTEXT */
.empty-state-card {
    background: #ffffff;
    padding: 60px 40px;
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

/* HARD PRINT LAYER STABILIZATION OVERRIDES */
@media print {
    header.main-navbar,
    footer.main-footer,
    .action-control-deck {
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

    .result-envelope {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    .bio-data-grid {
        background: transparent !important;
        border: 1px solid #000000 !important;
    }

    th {
        background: #f1f5f9 !important;
        color: #000000 !important;
        border-bottom: 2px solid #000000 !important;
    }

    td {
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .cgpa-display-panel {
        background: transparent !important;
        border: 2px solid #000000 !important;
    }
    
    .cgpa-display-panel h4,
    .cgpa-display-panel .gpa-score {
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
        <a href="dashboard.php">Dashboard</a>
        <a href="../enrollment/course_list.php">Courses</a>
        <a href="../enrollment/registered_courses.php">My Courses</a>
        <a href="result_slip.php" class="active">Result Slip</a>
        <a href="transcript.php">Transcript</a>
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

<?php if(count($results) > 0): ?>
<div class="result-envelope">

    <!-- INSTITUTION HEADER -->
    <div class="institution-header">
        <h2>Federal University Oye-Ekiti</h2>
        <p class="sub-title">Student Result Management System</p>
        <span class="document-tag">Official Semester Result Slip</span>
    </div>

    <!-- STUDENT METADATA SUMMARY SUB-BLOCK -->
    <div class="bio-data-grid">
        <div class="bio-item">
            <p><strong>Student Name:</strong> <?= htmlspecialchars($student_name) ?></p>
            <p><strong>Matric Number:</strong> <?= htmlspecialchars($matric_number) ?></p>
        </div>
        <div class="bio-item">
            <p><strong>Academic Level:</strong> <?= htmlspecialchars($student_level) ?> Level</p>
            <p><strong>Department:</strong> <?= htmlspecialchars($department) ?></p>
        </div>
        <div class="bio-item" style="text-align: right;">
            <p><strong>Issue Date:</strong> <?= date("F d, Y") ?></p>
            <p><strong>Status:</strong> Approved</p>
        </div>
    </div>

    <!-- METRICS DATA SCORE BOXES -->
    <div class="metrics-summary-row">
        <div class="metric-stat-box">
            <span class="lbl">Total Raw Marks</span>
            <span class="val"><?= $total_marks ?></span>
        </div>
        <div class="metric-stat-box">
            <span class="lbl">Total Registered Units</span>
            <span class="val"><?= $total_units ?></span>
        </div>
        <div class="metric-stat-box">
            <span class="lbl">Total Earned Points</span>
            <span class="val"><?= $total_points ?></span>
        </div>
    </div>

    <!-- MAIN EVALUATION COURSE DATA TABLE -->
    <div class="scrollable-table-holder">
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th style="text-align: center;">Credit Units</th>
                    <th style="text-align: center;">CA (30)</th>
                    <th style="text-align: center;">Exam (70)</th>
                    <th style="text-align: center;">Total</th>
                    <th style="text-align: center;">Grade</th>
                    <th style="text-align: center;">Grade Point</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): 
                    $combined_score = $r['ca_score'] + $r['exam_score'];
                    $grade_class = ($r['grade'] === 'F') ? 'grade-fail' : 'grade-pass';
                ?>
                <tr>
                    <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($r['course_code']) ?></td>
                    <td style="color: #475569;"><?= htmlspecialchars($r['course_title'] ?? 'N/A') ?></td>
                    <td style="text-align: center; font-weight: 500;"><?= htmlspecialchars($r['credit_unit']) ?></td>
                    <td style="text-align: center; color: #64748b;"><?= htmlspecialchars($r['ca_score']) ?></td>
                    <td style="text-align: center; color: #64748b;"><?= htmlspecialchars($r['exam_score']) ?></td>
                    <td style="text-align: center; font-weight: 600; color: #1e293b;"><?= $combined_score ?></td>
                    <td style="text-align: center;">
                        <span class="badge-grade <?= $grade_class ?>"><?= htmlspecialchars($r['grade']) ?></span>
                    </td>
                    <td style="text-align: center; font-weight: 600; color: #0f172a;"><?= number_format($r['grade_point'], 1) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- WEIGHTED METRIC CALCULATION DISPLAY -->
    <div class="cgpa-display-panel">
        <h4>Semester CGPA</h4>
        <div class="gpa-score"><?= number_format($cgpa, 2) ?></div>
    </div>

    <!-- REPORT GENERATION OPERATIONS -->
    <div class="action-control-deck">
        <button class="btn-print-action" onclick="window.print()">
            Print Document Copy
        </button>
    </div>

</div>
<?php else: ?>
    <div class="empty-state-card">
        <p>No verified performance data records are currently registered on your profile ledger.</p>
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
                <li><a href="dashboard.php">Dashboard Hub</a></li>
                <li><a href="../enrollment/registered_courses.php">My Course Profile</a></li>
                <li><a href="transcript.php">Cumulative Sheets</a></li>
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