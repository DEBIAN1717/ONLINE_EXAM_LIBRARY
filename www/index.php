<?php
require_once __DIR__ . '/includes/session.php';

// Redirect if already logged in
if (studentLoggedIn()) { header('Location: /aatol/student/dashboard.php'); exit; }
if (adminLoggedIn())   { header('Location: /aatol/admin/dashboard.php');   exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AATOL – Advance All The Things Online Library</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/auth.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="landing-page">

  <nav class="landing-nav">
    <div class="landing-logo">
      <div class="logo-icon"><i class="fas fa-book-open"></i></div>
      <div class="logo-text">AATOL</div>
    </div>
  </nav>

  <main class="landing-hero">
    <p class="animate-fade-in-up" style="animation-delay:.05s; display:inline-flex; align-items:center; gap:.5rem; background:var(--blue-light); color:var(--blue); padding:.4rem 1rem; border-radius:100px; font-size:.82rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; margin-bottom:1rem;">
      <i class="fas fa-graduation-cap"></i> Secondary School Examinations Portal
    </p>

    <h1 class="landing-title animate-fade-in-up" style="animation-delay:.15s;">
      Advance All The Things<br><span>Online Library</span>
    </h1>

    <p class="landing-sub animate-fade-in-up" style="animation-delay:.25s;">
      Access thousands of past examination papers — NECTA, Mock, and Normal —
      organised by form and year. Study smarter, perform better.
    </p>

    <div class="portal-grid animate-fade-in-up" style="animation-delay:.35s;">
      <!-- Student Portal -->
      <a href="/aatol/student/auth.php" class="portal-card student">
        <div class="portal-icon-wrap">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="portal-card-title">Student Portal</div>
        <div class="portal-card-desc">
          Browse, search and download past examination papers for your form and subject.
        </div>
        <span class="portal-btn btn">Enter Student Portal</span>
      </a>

      <!-- Admin Portal -->
      <a href="/aatol/admin/login.php" class="portal-card admin">
        <div class="portal-icon-wrap">
          <i class="fas fa-user-shield"></i>
        </div>
        <div class="portal-card-title">Admin Portal</div>
        <div class="portal-card-desc">
          Upload and manage examination papers, view download statistics and student analytics.
        </div>
        <span class="portal-btn btn">Enter Admin Portal</span>
      </a>
    </div>

    <!-- Feature highlights -->
    <div style="display:flex; gap:2rem; margin-top:3rem; flex-wrap:wrap; justify-content:center;" class="animate-fade-in-up" style="animation-delay:.5s;">
      <div style="display:flex; align-items:center; gap:.5rem; color:var(--text-muted); font-size:.85rem; font-weight:600;">
        <i class="fas fa-file-pdf" style="color:var(--red)"></i> PDF Downloads
      </div>
      <div style="display:flex; align-items:center; gap:.5rem; color:var(--text-muted); font-size:.85rem; font-weight:600;">
        <i class="fas fa-filter" style="color:var(--blue)"></i> Filter by Form &amp; Year
      </div>
      <div style="display:flex; align-items:center; gap:.5rem; color:var(--text-muted); font-size:.85rem; font-weight:600;">
        <i class="fas fa-shield-alt" style="color:var(--green)"></i> Secure &amp; Free
      </div>
      <div style="display:flex; align-items:center; gap:.5rem; color:var(--text-muted); font-size:.85rem; font-weight:600;">
        <i class="fas fa-mobile-alt" style="color:var(--purple)"></i> Mobile Friendly
      </div>
    </div>
  </main>

  <footer class="landing-footer">
    &copy; <?= date('Y') ?> <span>AATOL</span> – Advance All The Things Online Library.
    Built for secondary school students.
  </footer>

  <script src="/aatol/assets/js/main.js"></script>
</body>
</html>
