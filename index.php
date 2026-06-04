<?php
// 1. SESSION MANAGEMENT ENGINE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('includes/session.php');

// If user already possesses an active authenticated token, bypass landing page
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PortalEngine | Student Result Management System</title>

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

/* ================= EXTRAORDINARY GLASS-NAVBAR ================= */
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
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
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

/* ================= ULTRA HERO PLACEMENT ================= */
section.hero-viewport {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 90px 7%;
    background: radial-gradient(120% 120% at 50% 0%, #ffffff 0%, #f8fafc 100%);
}

.hero-layout-wrapper {
    width: 100%;
    max-width: 1300px;
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 90px;
    align-items: center;
}

.hero-content-context h1 {
    font-size: 3.6rem;
    font-weight: 800;
    line-height: 1.12;
    color: #0f172a;
    letter-spacing: -0.04em;
    margin-bottom: 24px;
}

.hero-content-context h1 span {
    background: linear-gradient(to right, #2563eb, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-content-context p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #475569;
    margin-bottom: 44px;
}

.action-trigger-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.action-trigger-row a {
    text-decoration: none;
    padding: 16px 32px;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 600;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-solid-primary {
    background: #0f172a;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
}

.btn-solid-primary:hover {
    background: #1e293b;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.3);
}

.btn-outline-secondary {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    box-shadow: 0 2px 4px rgba(0,0,0,0.01);
}

.btn-outline-secondary:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
    transform: translateY(-2px);
}

/* ================= COMPACT INTERACTIVE CARDS ================= */
.quad-grid-display {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.portal-feature-card {
    background: #ffffff;
    padding: 36px 30px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.portal-feature-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
    border-color: #cbd5e1;
}

.vector-icon-shield {
    width: 48px;
    height: 48px;
    background: #f1f5f9;
    color: #1e293b;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 26px;
}

.portal-feature-card h3 {
    color: #0f172a;
    margin-bottom: 12px;
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.portal-feature-card p {
    color: #64748b;
    font-size: 0.875rem;
    line-height: 1.65;
}

/* ================= MODERN SPECS / INFRASTRUCTURE ================= */
section.system-utilities-row {
    width: 100%;
    padding: 120px 7%;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
}

.section-context-header {
    text-align: center;
    margin-bottom: 70px;
}

.section-context-header h2 {
    font-size: 2.4rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.03em;
    margin-bottom: 14px;
}

.section-context-header p {
    color: #64748b;
    font-size: 1.1rem;
}

.utilities-layout-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
}

.utility-structural-card {
    background: #f8fafc;
    padding: 40px 32px;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    transition: all 0.25s ease;
}

.utility-structural-card:hover {
    background: #f1f5f9;
    border-color: #e2e8f0;
    transform: scale(1.01);
}

.utility-structural-card h4 {
    color: #0f172a;
    margin-bottom: 14px;
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.utility-structural-card p {
    color: #475569;
    line-height: 1.7;
    font-size: 0.9rem;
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

.footer-col ul { 
    list-style: none; 
}

.footer-col ul li { 
    margin-bottom: 14px; 
}

.footer-col ul li a { 
    color: #94a3b8; 
    text-decoration: none; 
    transition: all 0.2s ease;
    display: inline-block;
}

.footer-col ul li a:hover { 
    color: #38bdf8; 
    transform: translateX(4px);
}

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

.back-to-top-btn:hover {
    background: #334155;
}

.footer-bottom { 
    border-top: 1px solid #1e293b; 
    padding: 30px 0; 
    font-size: 0.8rem; 
}

.footer-bottom-container { 
    max-width: 1400px; 
    width: 86%; 
    margin: 0 auto; 
    display: flex; 
    justify-content: space-between; 
    align-items: center;
    flex-wrap: wrap; 
    gap: 20px; 
    color: #64748b; 
}

/* ================= RESPONSIVE TRANSLATIONS ================= */
@media(max-width: 1200px) {
    .hero-layout-wrapper {
        grid-template-columns: 1fr;
        gap: 70px;
    }
    .hero-content-context {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }
    .action-trigger-row {
        justify-content: center;
    }
    .footer-top {
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }
}

@media(max-width: 768px) {
    header.main-navbar {
        flex-direction: column;
        height: auto;
        padding: 24px 7%;
        gap: 20px;
    }
    .brand-wrapper {
        flex-direction: column;
        gap: 8px;
    }
    .hero-content-context h1 {
        font-size: 2.6rem;
    }
    .quad-grid-display {
        grid-template-columns: 1fr;
    }
    .footer-top {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    .footer-bottom-container {
        flex-direction: column;
        text-align: center;
    }
}
</style>
</head>
<body>

<header class="main-navbar">
    <div class="brand-wrapper">
        <div class="nav-brand">
            <h1>SRMS<span>.</span></h1>
        </div>
        <div class="status-pulse-badge">
            <span class="pulse-dot"></span>
            System Operational
        </div>
    </div>
    <nav class="nav-menu">
        <a href="auth/student_login.php">Student Portal</a>
        <a href="auth/lecturer_login.php">Lecturer Access</a>
        <a href="auth/admin_login.php" class="nav-btn-highlight">Admin Console</a>
    </nav>
</header>

<section class="hero-viewport">
    <div class="hero-layout-wrapper">
        
        <div class="hero-content-context">
            <h1>High-Integrity Student <span>Result Engine</span></h1>
            <p>
                An enterprise-grade academic record processing ecosystem optimized for secure ledger storage, instant GPA evaluation matrix arrays, course registration audits, and granular role isolation pathways.
            </p>
            <div class="action-trigger-row">
                <a href="auth/student_register.php" class="btn-solid-primary">
                    Student Registration
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="auth/lecturer_register.php" class="btn-outline-secondary">Lecturer Register</a>
                <a href="auth/admin_register.php" class="btn-outline-secondary">Admin Setup</a>
            </div>
        </div>

        <div class="quad-grid-display">
            
            <div class="portal-feature-card">
                <div class="vector-icon-shield">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3>Identity Portals</h3>
                <p>Isolated record structures built to serve real-time grade sheets, course structures, and secure print outputs.</p>
            </div>

            <div class="portal-feature-card">
                <div class="vector-icon-shield">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Faculty Core</h3>
                <p>Protected score upload forms equipped with immutable action-logging history tracking.</p>
            </div>

            <div class="portal-feature-card">
                <div class="vector-icon-shield">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <h3>CGPA Calculations</h3>
                <p>Mathematical execution engine compiling real-time weighted grade evaluations accurately.</p>
            </div>

            <div class="portal-feature-card">
                <div class="vector-icon-shield">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Role Gate Isolation</h3>
                <p>Granular encryption tokens verifying strict controller paths across administrative tiers.</p>
            </div>

        </div>
    </div>
</section>

<section class="system-utilities-row">
    <div class="section-context-header">
        <h2>System Infrastructure Specs</h2>
        <p>Purpose-built to decouple institutional operations data from systemic integrity threats.</p>
    </div>

    <div class="utilities-layout-grid">
        <div class="utility-structural-card">
            <h4>Course Matrix Registration</h4>
            <p>Enables systematic student curriculum selections verified relative to academic standing metrics.</p>
        </div>
        <div class="utility-structural-card">
            <h4>Result Pipeline Engine</h4>
            <p>Standardizes raw batch scores directly into localized institutional point schemas automatically.</p>
        </div>
        <div class="utility-structural-card">
            <h4>Transcript Ledger Core</h4>
            <p>Generates authenticated data objects optimized for printable document verification layouts.</p>
        </div>
        <div class="utility-structural-card">
            <h4>Footprint Access Audits</h4>
            <p>Maintains persistent operational tracing logs highlighting all secure state adjustments inside runtime memory.</p>
        </div>
    </div>
</section>

<footer class="main-footer">
    <div class="footer-top">
        <div class="footer-col">
            <h1 style="color: #fff; font-size: 1.3rem; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 10px;">PortalEngine<span>.</span></h1>
            <p>An enterprise-grade administrative engine tailored for result computation, performance data isolation, and programmatic verification frameworks.</p>
        </div>
        <div class="footer-col">
            <h4>System Boundaries</h4>
            <ul>
                <li><a href="auth/admin_login.php">Admin Console</a></li>
                <li><a href="auth/lecturer_login.php">Faculty Gateway</a></li>
                <li><a href="auth/student_login.php">Student Dashboard</a></li>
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