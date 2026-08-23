<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (studentLoggedIn()) { header('Location: /aatol/student/dashboard.php'); exit; }

$errors = [];
$values = ['first_name'=>'','last_name'=>'','email'=>'','phone'=>'','gender'=>'','age'=>'','school_name'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $fn    = trim($_POST['first_name']   ?? '');
        $ln    = trim($_POST['last_name']    ?? '');
        $email = trim($_POST['email']        ?? '');
        $pw    = $_POST['password']          ?? '';
        $pw2   = $_POST['password2']         ?? '';
        $phone = trim($_POST['phone']        ?? '');
        $gen   = trim($_POST['gender']       ?? '');
        $age   = trim($_POST['age']          ?? '');
        $sch   = trim($_POST['school_name']  ?? '');

        $values = compact('fn','ln','email','phone','gen','age','sch');

        if (strlen($fn) < 2)  $errors[] = 'First name must be at least 2 characters.';
        if (strlen($ln) < 2)  $errors[] = 'Last name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (strlen($pw) < 8)  $errors[] = 'Password must be at least 8 characters.';
        if (!preg_match('/[A-Z]/', $pw)) $errors[] = 'Password must contain at least one uppercase letter.';
        if (!preg_match('/\d/', $pw))    $errors[] = 'Password must contain at least one number.';
        if (!preg_match('/[^A-Za-z0-9]/', $pw)) $errors[] = 'Password must contain at least one special character.';
        if ($pw !== $pw2) $errors[] = 'Passwords do not match.';
        if (!preg_match('/^[+\d\s\-()]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';
        if (!in_array($gen, ['male','female'])) $errors[] = 'Please select a gender.';
        if (!is_numeric($age) || $age < 10 || $age > 30) $errors[] = 'Age must be between 10 and 30.';
        if (strlen($sch) < 2) $errors[] = 'School name must be at least 2 characters.';

        if (empty($errors)) {
            $db = getDB();
            $chk = $db->prepare('SELECT id FROM students WHERE email = ?');
            $chk->execute([$email]);
            if ($chk->fetch()) {
                $errors[] = 'An account with this email already exists.';
            } else {
                $hash = password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]);
                $ins  = $db->prepare(
                    'INSERT INTO students (first_name,last_name,email,password,phone,gender,age,school_name)
                     VALUES (?,?,?,?,?,?,?,?)'
                );
                $ins->execute([$fn, $ln, $email, $hash, $phone, $gen, (int)$age, $sch]);
                setFlash('success', 'Account created successfully! Please log in.');
                header('Location: /aatol/student/login.php');
                exit;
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
  <title>Register – Student Portal – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/auth.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-page" style="padding:2rem 1.5rem; align-items:flex-start;">

  <div class="auth-box" style="max-width:560px;">
    <a href="/aatol/student/auth.php" class="auth-back">
      <i class="fas fa-arrow-left"></i> Back
    </a>

    <div class="auth-header">
      <div class="auth-logo-wrap student">
        <i class="fas fa-user-plus"></i>
      </div>
      <h1 class="auth-title">Create Account</h1>
      <p class="auth-sub">Join AATOL to access past examination papers</p>
    </div>

    <?php if ($errors): ?>
      <div class="flash-msg flash-error">
        <span><?= implode('<br>', array_map('h', $errors)) ?></span>
        <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
      </div>
    <?php endif; ?>

    <form id="register-form" method="POST" novalidate>
      <?= csrfField() ?>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="first_name">First Name</label>
          <input type="text" id="first_name" name="first_name" class="form-control"
                 value="<?= h($values['first_name'] ?? '') ?>" placeholder="e.g. John" autocomplete="given-name" required>
          <span class="form-error" id="err_first_name"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name" class="form-control"
                 value="<?= h($values['last_name'] ?? '') ?>" placeholder="e.g. Doe" autocomplete="family-name" required>
          <span class="form-error" id="err_last_name"></span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               value="<?= h($values['email'] ?? '') ?>" placeholder="you@example.com" autocomplete="email" required>
        <span class="form-error" id="err_email"></span>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="pw-input-wrap">
          <input type="password" id="password" name="password" class="form-control"
                 placeholder="Min 8 chars, uppercase, number &amp; symbol" data-pw-strength required>
          <button type="button" class="pw-toggle"><i class="fas fa-eye"></i></button>
        </div>
        <div class="pw-strength mt-1">
          <div class="pw-strength-bar"><div class="pw-strength-fill" id="pw-fill"></div></div>
          <span class="pw-strength-label" id="pw-label"></span>
        </div>
        <span class="form-error" id="err_password"></span>
      </div>

      <div class="form-group">
        <label class="form-label" for="password2">Confirm Password</label>
        <div class="pw-input-wrap">
          <input type="password" id="password2" name="password2" class="form-control"
                 placeholder="Re-enter your password" required>
          <button type="button" class="pw-toggle"><i class="fas fa-eye"></i></button>
        </div>
        <span class="form-error" id="err_password2"></span>
      </div>

      <div class="form-group">
        <label class="form-label" for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" class="form-control"
               value="<?= h($values['phone'] ?? '') ?>" placeholder="+255 700 000 000" autocomplete="tel" required>
        <span class="form-error" id="err_phone"></span>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="gender">Gender</label>
          <select id="gender" name="gender" class="form-control" required>
            <option value="">Select gender</option>
            <option value="male"   <?= ($values['gender'] ?? '') === 'male'   ? 'selected':'' ?>>Male</option>
            <option value="female" <?= ($values['gender'] ?? '') === 'female' ? 'selected':'' ?>>Female</option>
          </select>
          <span class="form-error" id="err_gender"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="age">Age</label>
          <input type="number" id="age" name="age" class="form-control"
                 value="<?= h($values['age'] ?? '') ?>" min="10" max="30" placeholder="e.g. 17" required>
          <span class="form-error" id="err_age"></span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="school_name">School Name</label>
        <input type="text" id="school_name" name="school_name" class="form-control"
               value="<?= h($values['school_name'] ?? '') ?>" placeholder="e.g. St. Mary's Secondary School" required>
        <span class="form-error" id="err_school_name"></span>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
        <i class="fas fa-user-plus"></i> Create Account
      </button>
    </form>

    <p class="auth-switch">
      Already have an account? <a href="/aatol/student/login.php">Login here</a>
    </p>
  </div>

  <script src="/aatol/assets/js/main.js"></script>
  <script src="/aatol/assets/js/validation.js"></script>
</body>
</html>
