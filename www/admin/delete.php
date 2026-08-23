<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /aatol/admin/dashboard.php');
    exit;
}

if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Invalid request token.');
    header('Location: /aatol/admin/dashboard.php');
    exit;
}

$examId = (int) ($_POST['exam_id'] ?? 0);
if ($examId < 1) {
    setFlash('error', 'Invalid examination ID.');
    header('Location: /aatol/admin/dashboard.php');
    exit;
}

$db   = getDB();
$stmt = $db->prepare('SELECT id, title, file_path FROM examinations WHERE id = ?');
$stmt->execute([$examId]);
$exam = $stmt->fetch();

if (!$exam) {
    setFlash('error', 'Examination not found.');
    header('Location: /aatol/admin/dashboard.php');
    exit;
}

// Delete the physical file
$filePath = UPLOAD_DIR . $exam['file_path'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Delete DB record (download_logs cascade)
$db->prepare('DELETE FROM examinations WHERE id = ?')->execute([$examId]);

setFlash('success', 'Examination "' . $exam['title'] . '" has been deleted.');
header('Location: /aatol/admin/dashboard.php');
exit;
