<?php
// 1. ERROR REPORTING ENGINE (Prevents silent blank page crashes)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../includes/role_guard.php');
requireRole('lecturer');

include('../config/db.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$lecturer_name = $_SESSION['name'] ?? 'Lecturer';

/* ==========================================================================
   AJAX ENDPOINT: Fetch enrolled courses for a specific student dynamically
   ========================================================================== */
if (isset($_GET['get_courses']) && !empty($_GET['student_id'])) {
    header('Content-Type: application/json');
    $student_id = intval($_GET['student_id']);
    
    // Assuming you have an enrollments table connecting students to courses
    $stmt = $conn->prepare("
        SELECT c.id, c.course_code 
        FROM courses c
        JOIN enrollments e ON e.course_id = c.id
        WHERE e.student_id = ?
        ORDER BY c.course_code ASC
    ");
    $stmt->execute([$student_id]);
    $enrolled_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($enrolled_courses);
    exit;
}

/* ==========================================================================
   FETCH ALL STUDENTS ORDERED BY MATRIC NUMBER (Fixed column name here)
   ========================================================================== */
$students = $conn->query("SELECT id, matric_number FROM students ORDER BY matric_number ASC")->fetchAll();

$success = "";
$error = "";

/* ==========================================================================
   HANDLE RESULT SUBMISSION
   ========================================================================== */
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $ca = $_POST['ca_score'];
    $exam = $_POST['exam_score'];

    // Double check system guard to guarantee enrollment validity on form submit
    $check = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $check->execute([$student_id, $course_id]);
    
    if ($check->rowCount() === 0) {
        $error = "Security Error: The selected student is not enrolled in this course.";
    } else {
        $total = $ca + $exam;

        if ($total >= 70) { $grade = "A"; $gp = 5; }
        elseif ($total >= 60) { $grade = "B"; $gp = 4; }
        elseif ($total >= 50) { $grade = "C"; $gp = 3; }
        elseif ($total >= 45) { $grade = "D"; $gp = 2; }
        elseif ($total >= 40) { $grade = "E"; $gp = 1; }
        else { $grade = "F"; $gp = 0; }

        $stmt = $conn->prepare("
            INSERT INTO results 
            (student_id, course_id, ca_score, exam_score, grade, grade_point) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$student_id, $course_id, $ca, $exam, $grade, $gp]);
        $success = "Result saved successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enter Results | FacultyPortal</title>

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

/* CONTAINER & FORM CARD */
.container {
    width: 90%;
    max-width: 550px;
    margin: 50px auto;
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
    margin-bottom: 8px;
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

select, input[type="number"] {
    width: 100%;
    padding: 10px 14px;
    margin-bottom: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.95rem;
    color: #1e293b;
    outline: none;
    background-color: #fff;
    transition: all 0.2s ease;
}

select:focus, input[type="number"]:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
}

select:disabled {
    background-color: #f1f5f9;
    color: #94a3b8;
    cursor: not-allowed;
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

/* ALERTS */
.alert {
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 20px;
    text-align: center;
}
.alert-success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}
.alert-danger {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* FOOTER */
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
        <a href="enter_results.php" class="active">Enter Results</a>
        <a href="edit_result.php">Edit Results</a>
        <a href="grade_calculator.php">Calculator</a>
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
        <h2>Enter Student Results</h2>
        <p class="subtitle">Select student by Matric Number to access their enrolled courses</p>

        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            
            <label for="student_id">Student Matric Number</label>
            <select name="student_id" id="student_select" required>
                <option value="">-- Select Matric Number --</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= htmlspecialchars($s['matric_number']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="course_id">Enrolled Course</label>
            <select name="course_id" id="course_select" disabled required>
                <option value="">-- Select Student First --</option>
            </select>

            <label for="ca_score">Continuous Assessment (Max 40)</label>
            <input type="number" name="ca_score" min="0" max="40" placeholder="e.g. 32" required>

            <label for="exam_score">Examination Score (Max 60)</label>
            <input type="number" name="exam_score" min="0" max="60" placeholder="e.g. 48" required>

            <button type="submit" name="submit" class="btn-submit">
                Submit Grade Sheet
            </button>
        </form>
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

<script>
document.getElementById('student_select').addEventListener('change', function() {
    const studentId = this.value;
    const courseSelect = document.getElementById('course_select');
    
    // Clear old drop options
    courseSelect.innerHTML = '<option value="">-- Loading Enrolled Courses... --</option>';
    courseSelect.disabled = true;

    if (!studentId) {
        courseSelect.innerHTML = '<option value="">-- Select Student First --</option>';
        return;
    }

    // Call identical page script asynchronously via AJAX string query
    fetch(`enter_results.php?get_courses=1&student_id=${studentId}`)
        .then(response => response.json())
        .then(data => {
            courseSelect.innerHTML = '<option value="">-- Select Course --</option>';
            
            if (data.length === 0) {
                courseSelect.innerHTML = '<option value="">No active enrollments found</option>';
                return;
            }

            // Populate courses registered to this student
            data.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.course_code;
                courseSelect.appendChild(option);
            });
            
            courseSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error fetching courses:', error);
            courseSelect.innerHTML = '<option value="">Error fetching data</option>';
        });
});
</script>

</body>
</html>