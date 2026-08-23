<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireStudent();

$examId    = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$studentId = (int) $_SESSION['student_id'];

if ($examId < 1) {
    setFlash('error', 'Invalid examination.');
    header('Location: /aatol/student/dashboard.php');
    exit;
}

$db   = getDB();
$stmt = $db->prepare('SELECT id, title, file_name, file_path FROM examinations WHERE id = ?');
$stmt->execute([$examId]);
$exam = $stmt->fetch();

if (!$exam) {
    setFlash('error', 'Examination not found.');
    header('Location: /aatol/student/dashboard.php');
    exit;
}

$filePath = UPLOAD_DIR . $exam['file_path'];
if (!file_exists($filePath)) {
    setFlash('error', 'File not found on server. Please contact the administrator.');
    header('Location: /aatol/student/dashboard.php');
    exit;
}

// Log the download
$logStmt = $db->prepare(
    'INSERT INTO download_logs (exam_id, student_id, ip_address) VALUES (?,?,?)'
);
$logStmt->execute([$examId, $studentId, clientIp()]);

// Increment counter
$db->prepare('UPDATE examinations SET download_count = download_count + 1 WHERE id = ?')
   ->execute([$examId]);

// Serve the file
$safeFilename = preg_replace('/[^A-Za-z0-9._\- ]/', '_', $exam['title']) . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $safeFilename . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, no-cache');
header('Pragma: no-cache');

while (ob_get_level()) ob_end_clean();
readfile($filePath);
exit;
