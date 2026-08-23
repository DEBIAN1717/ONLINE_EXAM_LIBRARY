#!/usr/bin/env php
<?php
/**
 * AATOL – CLI Script: Add a New Admin
 *
 * Usage (terminal only – NOT via browser):
 *   php /path/to/aatol/scripts/add_admin.php
 *
 * Interactively prompts for admin details and inserts into the database.
 * Admin ID format: M-xxxx-xxxx-M-xxxx-xxxx-M  (M=letter, x=digit)
 * Example: A-1234-5678-B-9012-3456-C
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die("This script must be run from the command line only.\n");
}

require_once dirname(__DIR__) . '/config/db.php';

echo "\n";
echo "╔══════════════════════════════════════════════╗\n";
echo "║   AATOL – Add New Admin Account              ║\n";
echo "╚══════════════════════════════════════════════╝\n\n";

function prompt(string $label, bool $secret = false): string {
    echo $label . ': ';
    if ($secret && function_exists('system') && stripos(PHP_OS, 'WIN') === false) {
        system('stty -echo');
        $input = trim(fgets(STDIN));
        system('stty echo');
        echo "\n";
    } else {
        $input = trim(fgets(STDIN));
    }
    return $input;
}

function validateAdminId(string $id): bool {
    return (bool) preg_match('/^[A-Za-z]-\d{4}-\d{4}-[A-Za-z]-\d{4}-\d{4}-[A-Za-z]$/', $id);
}

// Collect inputs
$fn = '';
while (strlen($fn) < 2) {
    $fn = prompt('First Name (min 2 chars)');
    if (strlen($fn) < 2) echo "  ✗ First name too short.\n";
}

$ln = '';
while (strlen($ln) < 2) {
    $ln = prompt('Last Name  (min 2 chars)');
    if (strlen($ln) < 2) echo "  ✗ Last name too short.\n";
}

$adminId = '';
while (!validateAdminId($adminId)) {
    $adminId = prompt('Admin ID   (e.g. A-1234-5678-B-9012-3456-C)');
    if (!validateAdminId($adminId)) {
        echo "  ✗ Invalid format. Required: M-xxxx-xxxx-M-xxxx-xxxx-M\n";
        echo "     M = letter, x = digit. Example: B-5678-1234-C-0987-3456-D\n";
    }
}

$pw = '';
while (strlen($pw) < 8 || !preg_match('/[A-Z]/', $pw) || !preg_match('/\d/', $pw) || !preg_match('/[^A-Za-z0-9]/', $pw)) {
    $pw = prompt('Password   (min 8 chars, uppercase, digit, symbol)', true);
    if (strlen($pw) < 8)                        echo "  ✗ Too short (min 8 characters).\n";
    elseif (!preg_match('/[A-Z]/', $pw))        echo "  ✗ Must contain an uppercase letter.\n";
    elseif (!preg_match('/\d/', $pw))           echo "  ✗ Must contain a digit.\n";
    elseif (!preg_match('/[^A-Za-z0-9]/', $pw)) echo "  ✗ Must contain a special character.\n";
}

$pw2 = prompt('Confirm PW ', true);
if ($pw !== $pw2) {
    echo "\n  ✗ Passwords do not match. Aborting.\n\n";
    exit(1);
}

echo "\n";
echo "  Summary:\n";
echo "  Name    : $fn $ln\n";
echo "  Admin ID: $adminId\n";
echo "  Confirm? (y/N): ";
$confirm = strtolower(trim(fgets(STDIN)));
if ($confirm !== 'y') {
    echo "  Aborted.\n\n";
    exit(0);
}

// Insert
$hash = password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]);
$db   = getDB();

// Check duplicate
$chk = $db->prepare('SELECT id FROM admins WHERE admin_id = ?');
$chk->execute([$adminId]);
if ($chk->fetch()) {
    echo "\n  ✗ An admin with that Admin ID already exists.\n\n";
    exit(1);
}

$stmt = $db->prepare(
    'INSERT INTO admins (first_name, last_name, admin_id, password) VALUES (?,?,?,?)'
);
$stmt->execute([$fn, $ln, $adminId, $hash]);

echo "\n  ✅ Admin account created successfully!\n";
echo "  ─────────────────────────────────────────\n";
echo "  Name    : $fn $ln\n";
echo "  Admin ID: $adminId\n";
echo "  Login at: http://localhost/aatol/admin/login.php\n\n";
