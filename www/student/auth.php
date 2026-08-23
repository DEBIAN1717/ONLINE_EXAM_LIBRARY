<?php
require_once dirname(__DIR__) . '/includes/session.php';
if (studentLoggedIn()) { header('Location: /aatol/student/dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Portal – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/auth.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-page">

  <div class="auth-box">
    <a href="/aatol/" class="auth-back">
      <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <div class="auth-header">
      <div class="auth-logo-wrap student">
        <i class="fas fa-user-graduate"></i>
      </div>
      <h1 class="auth-title">Student Portal</h1>
      <p class="auth-sub">Access past examination papers for your studies</p>
    </div>

    <div class="auth-choice-grid">
      <a href="/aatol/student/login.php" class="auth-choice-btn">
        <i class="fas fa-sign-in-alt" style="color:var(--blue)"></i>
        <span>Login</span>
      </a>
      <a href="/aatol/student/register.php" class="auth-choice-btn">
        <i class="fas fa-user-plus" style="color:var(--green)"></i>
        <span>Register</span>
      </a>
    </div>

    <p style="text-align:center; margin-top:1.5rem; font-size:.82rem; color:var(--text-muted);">
      <i class="fas fa-lock" style="margin-right:.3rem"></i>
      Your information is kept secure and private.
    </p>
  </div>

  <script src="/aatol/assets/js/main.js"></script>
</body>
</html>
