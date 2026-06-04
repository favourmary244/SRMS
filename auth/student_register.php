<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/db.php');
include('../includes/functions.php');

if (isset($_POST['register'])) {

    $name = cleanInput($_POST['full_name']);
    $matric = cleanInput($_POST['matric_number']);
    $email = cleanInput($_POST['email']);
    $department = cleanInput($_POST['department']);
    $level = cleanInput($_POST['level']);
    $password = hashPassword($_POST['password']);

    $check = $conn->prepare("
        SELECT * FROM students 
        WHERE email = ? OR matric_number = ?
    ");
    $check->execute([$email, $matric]);

    if ($check->rowCount() > 0) {
        $error = "Student records already exist within the architecture!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO students 
            (matric_number, full_name, department, level, email, password)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $matric,
            $name,
            $department,
            $level,
            $email,
            $password
        ]);

        header("Location: student_login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration Node | PortalEngine</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* GLOBAL & BASE RESET STYLING */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

html, body {
    height: 100%;
}

body {
    background: #f8fafc;
    color: #1e293b;
    display: flex;
    flex-direction: column;
}

/* ================= COMPREHENSIVE GLASS-NAVBAR ================= */
header.main-navbar {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    padding: 0 7%;
    height: 84px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.02);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
}

.brand-wrapper {
    display: flex;
    align-items: center;
    gap: 16px;
}

.nav-brand h1 {
    font-size: 1.45rem;
    font-weight: 800;
    letter-spacing: -0.04em;
    color: #0f172a;
}

.nav-brand h1 span {
    color: #2563eb;
}

.status-pulse-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #166534;
}

.pulse-dot {
    width: 6px;
    height: 6px;
    background: #22c55e;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-menu a {
    text-decoration: none;
    color: #475569;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 11px 22px;
    border-radius: 10px;
    border: 1px solid transparent;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.nav-menu a:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.nav-menu a.nav-btn-highlight {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
}

.nav-menu a.nav-btn-highlight:hover {
    background: #1d4ed8;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    transform: translateY(-1px);
}

/* ================= MAIN CONTAINER VIEWPORT ================= */
.main-viewport {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 90px 20px;
    background: radial-gradient(120% 120% at 50% 0%, #ffffff 0%, #f8fafc 100%);
}

/* ================= REGISTRATION STRUCTURAL CARD ================= */
.auth-structural-card {
    width: 100%;
    max-width: 540px;
    background: #ffffff;
    padding: 50px 45px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.02), 0 20px 40px -5px rgba(0, 0, 0, 0.03);
}

.auth-card-header {
    text-align: center;
    margin-bottom: 35px;
}

.auth-card-header h2 {
    font-size: 1.85rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.03em;
    margin-bottom: 10px;
}

.auth-card-header p {
    color: #64748b;
    font-size: 0.925rem;
    line-height: 1.6;
}

/* ================= ALERT ERROR BANNER ================= */
.alert-error-wrapper {
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    padding: 14px 16px;
    border-radius: 10px;
    margin-bottom: 25px;
    font-size: 0.875rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-error-wrapper svg {
    color: #ef4444;
    flex-shrink: 0;
}

/* ================= FORMS & FIELD ENTRIES ARCHITECTURE ================= */
.form-field-group {
    margin-bottom: 22px;
}

.form-field-group label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-weight: 600;
    font-size: 0.85rem;
}

.input-vector-container {
    position: relative;
    display: flex;
    align-items: center;
}

.input-vector-container svg {
    position: absolute;
    left: 16px;
    color: #94a3b8;
    pointer-events: none;
    transition: color 0.2s ease;
}

.input-vector-container input {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 400;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.input-vector-container input::placeholder {
    color: #94a3b8;
}

.input-vector-container input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

.input-vector-container input:focus + svg {
    color: #2563eb;
}

/* ================= EXECUTIVE SUMBIT CONTROLLER ================= */
button.btn-execute-auth {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 10px;
    background: #0f172a;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 15px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

button.btn-execute-auth:hover {
    background: #1e293b;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.25);
}

/* ================= ROUTING SWITCH LINK ================= */
.auth-route-switch {
    margin-top: 25px;
    text-align: center;
    color: #64748b;
    font-size: 0.875rem;
}

.auth-route-switch a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
}

.auth-route-switch a:hover {
    text-decoration: underline;
}

/* ================= MASTER PIECE 4-COLUMN FOOTER ================= */
footer.main-footer {
    background: #0f172a;
    color: #94a3b8;
    font-size: 0.875rem;
    margin-top: auto;
    border-top: 1px solid #1e293b;
    width: 100%;
}

.footer-top {
    max-width: 1400px;
    width: 86%;
    margin: 0 auto;
    padding: 70px 0;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 60px;
}

.footer-col h4 {
    color: #f8fafc;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 22px;
    letter-spacing: 0.06em;
}

.footer-col p { 
    line-height: 1.7; 
    margin-top: 10px;
}

.footer-col ul { list-style: none; }
.footer-col ul li { margin-bottom: 14px; }
.footer-col ul li a { color: #94a3b8; text-decoration: none; transition: all 0.2s ease; display: inline-block; }
.footer-col ul li a:hover { color: #38bdf8; transform: translateX(4px); }

.back-to-top-btn {
    background: #1e293b;
    color: #f8fafc;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.2s ease;
}

.back-to-top-btn:hover { background: #334155; }

.footer-bottom { border-top: 1px solid #1e293b; padding: 30px 0; font-size: 0.8rem; }
.footer-bottom-container { max-width: 1400px; width: 86%; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; color: #64748b; }

/* ================= RESPONSIVE TRANSLATIONS ================= */
@media(max-width: 1200px) {
    .footer-top { grid-template-columns: 1fr 1fr; gap: 40px; }
}

@media(max-width: 768px) {
    header.main-navbar { flex-direction: column; height: auto; padding: 24px 7%; gap: 20px; }
    .brand-wrapper { flex-direction: column; gap: 8px; }
    .auth-structural-card { padding: 40px 25px; }
    .footer-top { grid-template-columns: 1fr; gap: 40px; }
    .footer-bottom-container { flex-direction: column; text-align: center; }
}
</style>
</head>
<body>

<header class="main-navbar">
    <div class="brand-wrapper">
        <div class="nav-brand">
            <h1>PortalEngine<span>.</span></h1>
        </div>
        <div class="status-pulse-badge">
            <span class="pulse-dot"></span>
            System Operational
        </div>
    </div>
    <nav class="nav-menu">
        <a href="../index.php">Home</a>
        <a href="student_login.php">Login</a>
        <a href="student_register.php" class="nav-btn-highlight">Register Portal</a>
    </nav>
</header>

<div class="main-viewport">

    <div class="auth-structural-card">

        <div class="auth-card-header">
            <h2>Initialize Student Node</h2>
            <p>Establish your unified identity record inside the ledger structure to manage course tracks and compile evaluations.</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert-error-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-field-group">
                <label for="full_name">Legal Full Name</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <input 
                        type="text" 
                        id="full_name"
                        name="full_name" 
                        placeholder="John Doe"
                        required
                    >
                </div>
            </div>

            <div class="form-field-group">
                <label for="matric_number">Matriculation Identifier</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg>
                    <input 
                        type="text" 
                        id="matric_number"
                        name="matric_number" 
                        placeholder="e.g. CSC/2000/0041"
                        required
                    >
                </div>
            </div>

            <div class="form-field-group">
                <label for="email">Institutional Email Address</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        placeholder="name@institution.edu.ng"
                        required
                    >
                </div>
            </div>

            <div class="form-field-group">
                <label for="department">Academic Faculty/Department</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/></svg>
                    <input 
                        type="text" 
                        id="department"
                        name="department" 
                        placeholder="Computer Science & Engineering"
                        required
                    >
                </div>
            </div>

            <div class="form-field-group">
                <label for="level">Current Level Tier</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <input 
                        type="text" 
                        id="level"
                        name="level" 
                        placeholder="e.g. 100L, 400L"
                        required
                    >
                </div>
            </div>

            <div class="form-field-group">
                <label for="password">Create Secure Access Key</label>
                <div class="input-vector-container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        placeholder="••••••••••••"
                        required
                    >
                </div>
            </div>

            <button type="submit" name="register" class="btn-execute-auth">
                <span>Commit Registry Node</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>

        </form>

        <div class="auth-route-switch">
            Already verified inside the node? <a href="student_login.php">Sign In</a>
        </div>

    </div>

</div>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h1 style="color: #fff; font-size: 1.3rem; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 10px;">PortalEngine<span>.</span></h1>
            <p>An enterprise-grade administrative engine tailored for result computation, performance data isolation, and programmatic verification frameworks.</p>
        </div>
        <div class="footer-col">
            <h4>System Boundaries</h4>
            <ul>
                <li><a href="admin_login.php">Admin Console</a></li>
                <li><a href="lecturer_login.php">Faculty Gateway</a></li>
                <li><a href="student_login.php">Student Dashboard</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Legal & Compliance</h4>
            <ul>
                <li><a href="#">Security Protocols</a></li>
                <li><a href="#">Data Storage Policies</a></li>
                <li><a href="#">Terms of Architecture</a></li>
            </ul>
        </div>
        <div class="footer-col" style="display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start;">
            <div>
                <h4>Support Center</h4>
                <p style="font-size: 0.8rem; color: #64748b;">Support Node Active:</p>
                <a href="mailto:support@fuooye.edu.ng" style="color: #38bdf8; text-decoration: none; font-size: 0.85rem; font-weight: 500;">support@fuooye.edu.ng</a>
            </div>
            <a href="#" class="back-to-top-btn" style="margin-top: 20px;">
                Top
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
            </a>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <span>Student Result Management System © 2026 | Federal University Oye-Ekiti. All Rights Reserved.</span>
            <span>Environment Node: Securely Isolated</span>
        </div>
    </div>
</footer>

</body>
</html>