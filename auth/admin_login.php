<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/db.php');
include('../includes/functions.php');
include('../includes/session.php');

if (isset($_POST['login'])) {

    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);

    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        $_SESSION['name'] = $admin['full_name'];

        header("Location: ../dashboard.php");
        exit();

    } else {
        $error = "Critical: Authentication failed for administrative credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>System Admin Core | PortalEngine</title>

<!-- GOOGLE FONTS HUB -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* GLOBAL BASE */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
html, body { height: 100%; }
body { background: #f1f5f9; color: #1e293b; display: flex; flex-direction: column; }

/* GLASS-NAVBAR */
header.main-navbar {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(12px);
    padding: 0 7%; height: 84px;
    display: flex; justify-content: space-between; align-items: center;
    border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000;
}

.brand-wrapper { display: flex; align-items: center; gap: 16px; }
.nav-brand h1 { font-size: 1.45rem; font-weight: 800; color: #0f172a; }
.nav-brand h1 span { color: #dc2626; } /* Red for Admin */

.nav-menu { display: flex; gap: 8px; }
.nav-menu a { text-decoration: none; color: #475569; font-size: 0.85rem; font-weight: 600; padding: 10px 18px; border-radius: 10px; transition: 0.2s; }
.nav-menu a:hover { background: #f1f5f9; color: #0f172a; }
.nav-menu a.active { background: #fee2e2; color: #b91c1c; }

/* VIEWPORT */
.main-viewport { flex: 1; display: flex; justify-content: center; align-items: center; padding: 40px 20px; }

/* ADMIN CARD */
.admin-card {
    width: 100%; max-width: 440px; background: #ffffff; padding: 45px;
    border-radius: 20px; border-top: 6px solid #b91c1c;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
}

.admin-card h2 { font-size: 1.6rem; margin-bottom: 8px; color: #0f172a; }
.admin-card p { color: #64748b; font-size: 0.9rem; margin-bottom: 25px; }

/* FORM & ERRORS */
.alert-error {
    background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;
    padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem;
}

.form-group { margin-bottom: 18px; }
input {
    width: 100%; padding: 14px; border: 1px solid #cbd5e1; border-radius: 10px;
    font-size: 0.95rem; background: #f8fafc; transition: 0.2s;
}
input:focus { outline: none; border-color: #b91c1c; background: white; }

button.btn-admin {
    width: 100%; padding: 15px; border: none; border-radius: 10px;
    background: #b91c1c; color: white; font-weight: 700; cursor: pointer;
    transition: 0.2s; margin-top: 10px;
}
button.btn-admin:hover { background: #991b1b; }

/* FOOTER */
footer.main-footer {
    background: #ffffff; text-align: center; padding: 25px;
    border-top: 1px solid #e2e8f0; color: #64748b; font-size: 0.85rem;
}
</style>
</head>
<body>

<header class="main-navbar">
    <div class="brand-wrapper">
        <div class="nav-brand"><h1>PortalEngine<span>.Admin</span></h1></div>
    </div>
    <nav class="nav-menu">
        <a href="../index.php">Home</a>
        <a href="admin_login.php" class="active">Admin</a>
        <a href="lecturer_login.php">Lecturer</a>
        <a href="student_login.php">Student</a>
    </nav>
</header>

<div class="main-viewport">
    <div class="admin-card">
        <h2>Administrator Core</h2>
        <p>Restricted access: Superuser authentication required for system-wide configuration.</p>

        <?php if(isset($error)): ?>
            <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Administrator Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Access Key" required>
            </div>
            <button type="submit" name="login" class="btn-admin">Authenticate Session</button>
        </form>

        <div style="margin-top: 25px; text-align: center; font-size: 0.8rem; color: #94a3b8;">
            Hardware ID Authorized Only
        </div>
    </div>
</div>

<footer class="main-footer">
    Student Result Management System © 2026 | Secure Admin Node
</footer>

</body>
</html>