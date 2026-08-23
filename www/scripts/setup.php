<?php
/**
 * AATOL – One-Time Setup Script
 *
 * Run this script ONCE via browser: http://localhost/aatol/scripts/setup.php
 * It resets the default admin password to a secure bcrypt hash.
 * DELETE THIS FILE after running it.
 *
 * Default admin credentials:
 *   First Name : John
 *   Last Name  : Admin
 *   Admin ID   : A-1234-5678-B-9012-3456-C
 *   Password   : Admin@AATOL2026!
 */

// Prevent running in production without explicit confirmation
define('SETUP_KEY', 'AATOL_SETUP_2026');

if (($_GET['key'] ?? '') !== SETUP_KEY) {
    http_response_code(403);
    die('<h2 style="font-family:sans-serif;padding:2rem">Access denied.<br>
         Append <code>?key=AATOL_SETUP_2026</code> to the URL to proceed.</h2>');
}

require_once dirname(__DIR__) . '/config/db.php';

$password = 'Admin@AATOL2026!';
$hash     = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$db = getDB();

// Update default admin hash
$stmt = $db->prepare("UPDATE admins SET password = ? WHERE admin_id = 'A-1234-5678-B-9012-3456-C'");
$stmt->execute([$hash]);
$updated = $stmt->rowCount();

echo '<!DOCTYPE html><html><head><meta charset="UTF-8">
<title>AATOL Setup</title>
<style>
  body{font-family:sans-serif;background:#f4f7ff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
  .box{background:#fff;border-radius:16px;padding:2.5rem;max-width:500px;width:100%;box-shadow:0 8px 32px rgba(0,0,0,.1);text-align:center}
  h1{color:#0070F3;margin-bottom:1rem} pre{background:#f0f4ff;padding:1rem;border-radius:8px;text-align:left}
  .success{color:#00B341;font-weight:700} .warn{color:#FF6B00;font-weight:700;margin-top:1.5rem}
</style></head><body>
<div class="box">
  <h1>&#9989; Setup Complete</h1>';

if ($updated > 0) {
    echo '<p class="success">Default admin password has been securely hashed.</p>';
} else {
    echo '<p style="color:#FF3B3B">Admin account not found. Make sure aatol.sql was imported first.</p>';
}

echo '<pre><strong>Default Admin Credentials:</strong>
First Name  : John
Last Name   : Admin
Admin ID    : A-1234-5678-B-9012-3456-C
Password    : Admin@AATOL2026!</pre>

<p class="warn">&#9888; IMPORTANT: Delete this file immediately!<br>
<code>rm /path/to/aatol/scripts/setup.php</code></p>

<p style="margin-top:1rem">
  <a href="/aatol/admin/login.php" style="background:#0070F3;color:#fff;padding:.7rem 1.4rem;border-radius:8px;text-decoration:none;font-weight:700">
    Go to Admin Login
  </a>
</p>
</div></body></html>';
