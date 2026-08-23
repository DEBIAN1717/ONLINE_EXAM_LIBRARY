<?php
// ============================================================
// AATOL – Database & Application Configuration
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'aatol_db');
define('DB_USER', 'aatol_user');       // Change after setup
define('DB_PASS', 'AatolDB@2026!');    // Change after setup
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME',  'AATOL – Advance All The Things Online Library');
define('SITE_SHORT', 'AATOL');

// Absolute server path to uploads folder
define('UPLOAD_DIR',  dirname(__DIR__) . '/uploads/exams/');

// Max PDF upload size: 20 MB
define('MAX_UPLOAD_BYTES', 20 * 1024 * 1024);

// Supported exam years range
define('YEAR_MIN', 2019);
define('YEAR_MAX', (int) date('Y'));

// ============================================================
// PDO Connection (singleton-style)
// ============================================================
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_FOUND_ROWS   => true,
            ]);
        } catch (PDOException $e) {
            // Never expose details in production
            error_log('AATOL DB Error: ' . $e->getMessage());
            http_response_code(500);
            die('<h2 style="font-family:sans-serif;color:#c00;padding:2rem">
                 Database connection failed. Please contact the administrator.</h2>');
        }
    }
    return $pdo;
}
