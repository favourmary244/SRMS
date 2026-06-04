<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/db.php');
include('../includes/functions.php');

/* ===== SECRET KEY (CHANGE THIS) ===== */
$LECTURER_SECRET_KEY = "FUOYE-LECTURER-2026";

if (isset($_POST['register'])) {

    $name = cleanInput($_POST['full_name']);
    $email = cleanInput($_POST['email']);
    $department = cleanInput($_POST['department']);
    $password = hashPassword($_POST['password']);
    $secret_key = $_POST['secret_key'];

    /* ===== CHECK SECRET KEY ===== */
    if ($secret_key !== $LECTURER_SECRET_KEY) {
        $error = "Access Denied: Invalid Secret Authorization Key.";
    } else {

        $check = $conn->prepare("SELECT * FROM lecturers WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Lecturer credentials already exist within the ledger.";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO lecturers (full_name, email, department, password)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([$name, $email, $department, $password]);

            header("Location: lecturer_login.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Registration Node | PortalEngine</title>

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
    gap: 8px;
}

.nav-menu a {
    text-decoration: none;
    color: #475569;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 10px;
    transition: all 0.2s ease;
}

.nav-menu a:hover, .nav-menu a.active {
    background: #f1f5f9;
    color: #0f172a;
}

.nav-menu a.nav-btn-highlight {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    margin-left: 6px;
}

/* ================= VIEWPORT & CARD STYLING ================= */
.main-viewport {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 80px 20px;
    background: radial-gradient(120% 120% at 50% 0%, #ffffff 0%, #f8fafc 100%);
}

.auth-structural-card {
    width: 100%;
    max-width: 500px;
    background: #ffffff;
    padding: 45px 40px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.02), 0 20px 40px -5px rgba(0, 0, 0, 0.03);
}

.auth-card-header { text-align: center; margin-bottom: 30px; }
.auth-card-header h2 { font-size: 1.7rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }

/* ================= ALERT & FORM ================= */
.alert-error-wrapper {
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.form-field-group { margin-bottom: 20px; }
.form-field-group label { display: block; margin-bottom: 6px; color: #334155; font-weight: 600; font-size: 0.8rem; }

.input-vector-container { position: relative; }
.input-vector-container input {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.95rem;
    background: #ffffff;
    transition: all 0.2s ease;
}

.input-vector-container input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

button.btn-execute-auth {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 10px;
    background: #0f172a;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    transition: all 0.2s ease;
}

button.btn-execute-auth:hover { background: #1e293b; }

/* ================= MASTER PIECE 4-COLUMN FOOTER ================= */
footer.main-footer {
    background: #0f172a;
    color: #94a3b8;
    font-size: 0.875rem;
    margin-top: auto;
    border-top: 1px solid #1e293b;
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

.footer-col h4 { color: #f8fafc; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 22px; }
.footer-col ul { list-style: none; }
.footer-col ul li { margin-bottom: 12px; }
.footer-col ul li a { color: #94a3b8; text-decoration: none; transition: 0.2s; }
.footer-col ul li a:hover { color: #38bdf8; }

.footer-bottom { border-top: 1px solid #1e293b; padding: 30px 0; font-size: 0.8rem; text-align: center; color: #64748b; }
</style>
</head>
<body>

<header class="main-navbar">
    <div class="brand-wrapper">
        <div class="nav-brand"><h1>PortalEngine<span>.</span></h1></div>
        <div class="status-pulse-badge"><span class="pulse-dot"></span> System Operational</div>
    </div>
    <nav class="nav-menu">
        <a href="../index.php">Home</a>
        <a href="lecturer_login.php">Login</a>
        <a href="lecturer_register.php" class="active">Register</a>
    </nav>
</header>

<div class="main-viewport">
    <div class="auth-structural-card">
        <div class="auth-card-header">
            <h2>Faculty Registration</h2>
            <p style="color: #64748b; font-size: 0.9rem;">Register a new faculty account to begin managing course outcomes.</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert-error-wrapper"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-field-group">
                <label>Full Legal Name</label>
                <div class="input-vector-container"><input type="text" name="full_name" placeholder="Prof. John Smith" required></div>
            </div>
            <div class="form-field-group">
                <label>Institutional Email</label>
                <div class="input-vector-container"><input type="email" name="email" placeholder="name@fuooye.edu.ng" required></div>
            </div>
            <div class="form-field-group">
                <label>Department</label>
                <div class="input-vector-container"><input type="text" name="department" placeholder="e.g. Electrical Engineering" required></div>
            </div>
            <div class="form-field-group">
                <label>Access Secret Key</label>
                <div class="input-vector-container"><input type="password" name="secret_key" placeholder="••••••••••••" required></div>
            </div>
            <div class="form-field-group">
                <label>Secure Password</label>
                <div class="input-vector-container"><input type="password" name="password" placeholder="••••••••••••" required></div>
            </div>
            <button type="submit" name="register" class="btn-execute-auth">Initialize Account</button>
        </form>
    </div>
</div>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h1 style="color: #fff; font-size: 1.3rem;">PortalEngine<span>.</span></h1>
            <p>Enterprise-grade academic management.</p>
        </div>
        <div class="footer-col">
            <h4>System</h4>
            <ul>
                <li><a href="admin_login.php">Admin</a></li>
                <li><a href="lecturer_login.php">Lecturer</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Compliance</h4>
            <ul>
                <li><a href="#">Protocols</a></li>
                <li><a href="#">Terms</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <p style="color: #38bdf8;">support@fuooye.edu.ng</p>
        </div>
    </div>
    <div class="footer-bottom">
        Student Result Management System © 2026 | Federal University Oye-Ekiti.
    </div>
</footer>

</body>
</html>