<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (studentLoggedIn()) { header('Location: /aatol/student/dashboard.php'); exit; }

$error = '';
$values = ['first_name'=>'','last_name'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $fn = trim($_POST['first_name'] ?? '');
        $ln = trim($_POST['last_name']  ?? '');
        $pw = $_POST['password']        ?? '';

        $values = ['first_name' => $fn, 'last_name' => $ln];

        if (!$fn || !$ln || !$pw) {
            $error = 'All fields are required.';
        } else {
            $db  = getDB();
            $stmt = $db->prepare(
                'SELECT id, first_name, last_name, password, is_active
                 FROM students WHERE first_name = ? AND last_name = ? LIMIT 1'
            );
            $stmt->execute([$fn, $ln]);
            $student = $stmt->fetch();

            if ($student && $student['is_active'] && password_verify($pw, $student['password'])) {
                session_regenerate_id(true);
                $_SESSION['student_id']   = $student['id'];
                $_SESSION['student_name'] = $student['first_name'] . ' ' . $student['last_name'];
                $redirect = $_SESSION['redirect_after_login'] ?? '/aatol/student/dashboard.php';
                unset($_SESSION['redirect_after_login']);
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Invalid credentials. Please check your name and password.';
                // Intentional short delay to slow brute-force
                usleep(500_000);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/auth.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-page">

  <div class="auth-box">
    <a href="/aatol/student/auth.php" class="auth-back">
      <i class="fas fa-arrow-left"></i> Back
    </a>

    <div class="auth-header">
      <div class="auth-logo-wrap student">
        <i class="fas fa-sign-in-alt"></i>
      </div>
      <h1 class="auth-title">Student Login</h1>
      <p class="auth-sub">Welcome back — enter your details to continue</p>
    </div>

    <?= renderFlash() ?>

    <?php if ($error): ?>
      <div class="flash-msg flash-error">
        <span><?= h($error) ?></span>
        <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
      </div>
    <?php endif; ?>

    <form method="POST">
      <?= csrfField() ?>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="first_name">First Name</label>
          <input type="text" id="first_name" name="first_name" class="form-control"
                 value="<?= h($values['first_name']) ?>" placeholder="John" autocomplete="given-name" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name" class="form-control"
                 value="<?= h($values['last_name']) ?>" placeholder="Doe" autocomplete="family-name" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="pw-input-wrap">
          <input type="password" id="password" name="password" class="form-control"
                 placeholder="Your password" autocomplete="current-password" required>
          <button type="button" class="pw-toggle"><i class="fas fa-eye"></i></button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>
    </form>

    <p class="auth-switch">
      Don't have an account? <a href="/aatol/student/register.php">Register here</a>
    </p>
  </div>

  <script src="/aatol/assets/js/main.js"></script>
</body>
</html>
