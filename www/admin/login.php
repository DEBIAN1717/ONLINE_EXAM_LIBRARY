<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (adminLoggedIn()) { header('Location: /aatol/admin/dashboard.php'); exit; }

$error  = '';
$values = ['first_name'=>'','last_name'=>'','admin_id'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $fn      = trim($_POST['first_name'] ?? '');
        $ln      = trim($_POST['last_name']  ?? '');
        $adminId = trim($_POST['admin_id']   ?? '');
        $pw      = $_POST['password']        ?? '';

        $values = compact('fn', 'ln', 'adminId');

        if (!$fn || !$ln || !$adminId || !$pw) {
            $error = 'All fields are required.';
        } elseif (!validateAdminId($adminId)) {
            $error = 'Invalid Admin ID format. Required: M-xxxx-xxxx-M-xxxx-xxxx-M';
        } else {
            $db   = getDB();
            $stmt = $db->prepare(
                'SELECT id, first_name, last_name, password, is_active
                 FROM admins WHERE first_name=? AND last_name=? AND admin_id=? LIMIT 1'
            );
            $stmt->execute([$fn, $ln, $adminId]);
            $admin = $stmt->fetch();

            if ($admin && $admin['is_active'] && password_verify($pw, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['first_name'] . ' ' . $admin['last_name'];
                header('Location: /aatol/admin/dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials. Please check all fields.';
                usleep(600_000);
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
  <title>Admin Login – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/auth.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-page admin-bg">

  <div class="auth-box">
    <a href="/aatol/" class="auth-back">
      <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <div class="auth-header">
      <div class="auth-logo-wrap admin">
        <i class="fas fa-user-shield"></i>
      </div>
      <h1 class="auth-title">Admin Login</h1>
      <p class="auth-sub">Restricted access – authorised personnel only</p>
    </div>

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
                 value="<?= h($values['fn'] ?? '') ?>" placeholder="John" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name" class="form-control"
                 value="<?= h($values['ln'] ?? '') ?>" placeholder="Admin" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="admin_id">Admin ID</label>
        <input type="text" id="admin_id" name="admin_id" class="form-control"
               value="<?= h($values['adminId'] ?? '') ?>" placeholder="A-1234-5678-B-9012-3456-C"
               autocomplete="off" spellcheck="false" required>
        <div class="id-format-hint">
          <i class="fas fa-info-circle"></i>
          Format: <strong>M-xxxx-xxxx-M-xxxx-xxxx-M</strong>
          &nbsp;(M=letter, x=digit)
        </div>
        <span class="form-error" id="admin_id_error">
          Invalid format. Example: A-1234-5678-B-9012-3456-C
        </span>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="pw-input-wrap">
          <input type="password" id="password" name="password" class="form-control"
                 placeholder="Your password" autocomplete="current-password" required>
          <button type="button" class="pw-toggle"><i class="fas fa-eye"></i></button>
        </div>
      </div>

      <button type="submit" class="btn btn-success btn-block btn-lg mt-2">
        <i class="fas fa-sign-in-alt"></i> Login as Admin
      </button>
    </form>
  </div>

  <script src="/aatol/assets/js/main.js"></script>
  <script src="/aatol/assets/js/validation.js"></script>
</body>
</html>
