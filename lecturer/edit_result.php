<?php
require_once('../includes/role_guard.php');
requireRole('lecturer');

include('../config/db.php');

session_start();
$lecturer_id = $_SESSION['user_id'];
$lecturer_name = $_SESSION['name'];

/* ================= UPDATE RESULT ================= */
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $ca = $_POST['ca_score'];
    $exam = $_POST['exam_score'];

    $total = $ca + $exam;

    // Grade + GP logic
    if ($total >= 70) {
        $grade = "A";
        $gp = 5;
    } elseif ($total >= 60) {
        $grade = "B";
        $gp = 4;
    } elseif ($total >= 50) {
        $grade = "C";
        $gp = 3;
    } elseif ($total >= 45) {
        $grade = "D";
        $gp = 2;
    } elseif ($total >= 40) {
        $grade = "E";
        $gp = 1;
    } else {
        $grade = "F";
        $gp = 0;
    }

    /* ================= GET OLD DATA FOR AUDIT ================= */
    $old = $conn->prepare("
        SELECT r.*, c.course_code 
        FROM results r
        JOIN courses c ON r.course_id = c.id
        WHERE r.id = ?
    ");
    $old->execute([$id]);
    $oldData = $old->fetch();

    /* ================= UPDATE RESULT ================= */
    $stmt = $conn->prepare("
        UPDATE results
        SET ca_score = ?,
            exam_score = ?,
            grade = ?,
            grade_point = ?,
            updated_by = ?,
            updated_at = NOW()
        WHERE id = ?
    ");

    $stmt->execute([
        $ca,
        $exam,
        $grade,
        $gp,
        $lecturer_id,
        $id
    ]);

    /* ================= AUDIT LOG (FULL TRACKING) ================= */
    $log = $conn->prepare("
        INSERT INTO audit_logs 
        (
            user_id,
            lecturer_name,
            course_code,
            old_ca,
            old_exam,
            new_ca,
            new_exam,
            grade,
            grade_point,
            action,
            created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $log->execute([
        $lecturer_id,
        $lecturer_name,
        $oldData['course_code'],
        $oldData['ca_score'],
        $oldData['exam_score'],
        $ca,
        $exam,
        $grade,
        $gp,
        "UPDATED RESULT ID $id"
    ]);

    $success = "Result updated successfully!";
}

/* ================= FETCH RESULTS ================= */
$results = $conn->query("
    SELECT r.*, c.course_code
    FROM results r
    JOIN courses c ON r.course_id = c.id
    ORDER BY r.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Results | Lecturer Portal</title>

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

/* BREADCRUMB & HEADER */
.page-header {
    margin-bottom: 25px;
}

.breadcrumb {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 8px;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.02em;
}

/* ALERTS */
.success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    padding: 14px 20px;
    margin-bottom: 25px;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 500;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

/* DATA CARD & TABLE wrapper */
.card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

th {
    background: #f8fafc;
    color: #475569;
    padding: 16px 24px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 2px solid #e2e8f0;
}

td {
    padding: 16px 24px;
    font-size: 0.95rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

tr:hover {
    background: #f8fafc;
}

/* INPUT UI */
input[type="number"] {
    width: 85px;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #1e293b;
    text-align: center;
    outline: none;
    transition: all 0.2s ease;
}

input[type="number"]:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
}

/* DYNAMIC GRADE BADGES */
.badge-grade {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.85rem;
    text-align: center;
    background: #f1f5f9;
    color: #475569;
}

/* BUTTONS */
.btn-update {
    background: #2563eb;
    color: #ffffff;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.btn-update:hover {
    background: #1d4ed8;
}

.btn-update:active {
    transform: scale(0.98);
}

/* FOOTER */
footer {
    background: #0f172a;
    color: #94a3b8;
    text-align: center;
    padding: 20px;
    font-size: 0.85rem;
    margin-top: auto;
    border-top: 1px solid #1e293b;
}
</style>
</head>
<body>

<header class="main-navbar">
    <div class="nav-brand">
        <h1>FacultyPortal</h1>
    </div>
    
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="edit_result.php" class="active">Grade Management</a>
        <a href="my_courses.php">My Courses</a>
        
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

    <div class="page-header">
        <div class="breadcrumb">Lecturer Panel &nbsp;/&nbsp; Grading System</div>
        <h2 class="page-title">Edit Student Results</h2>
    </div>

    <?php if(isset($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>CA Score (40)</th>
                        <th>Exam Score (60)</th>
                        <th>Current Grade</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($results as $r): ?>
                    <tr>
                        <form method="POST">
                            <td>
                                <strong><?= htmlspecialchars($r['course_code']) ?></strong>
                            </td>
                            <td>
                                <input type="number" name="ca_score" min="0" max="40" value="<?= $r['ca_score'] ?>" required>
                            </td>
                            <td>
                                <input type="number" name="exam_score" min="0" max="60" value="<?= $r['exam_score'] ?>" required>
                            </td>
                            <td>
                                <span class="badge-grade"><?= $r['grade'] ?></span>
                            </td>
                            <td style="text-align: right;">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button type="submit" name="update" class="btn-update">Update</button>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer>
    <p>Student Result Management System © 2026</p>
</footer>

</body>
</html>