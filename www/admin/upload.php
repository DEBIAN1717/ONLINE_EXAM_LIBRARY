<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireAdmin();

$errors = [];
$values = ['title'=>'','form'=>'','exam_type'=>'','year'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $title    = trim($_POST['title']     ?? '');
        $form     = (int) ($_POST['form']    ?? 0);
        $examType = trim($_POST['exam_type'] ?? '');
        $year     = (int) ($_POST['year']    ?? 0);

        $values = compact('title','form','examType','year');

        // Validate text fields
        if (strlen($title) < 3)  $errors[] = 'Title must be at least 3 characters.';
        if ($form < 1 || $form > 6) $errors[] = 'Form must be between 1 and 6.';
        if (!in_array($examType, ['necta','mock','normal'])) $errors[] = 'Invalid exam type.';
        if ($year < YEAR_MIN || $year > YEAR_MAX) $errors[] = 'Year must be between ' . YEAR_MIN . ' and ' . YEAR_MAX . '.';

        // Validate file
        if (empty($_FILES['exam_file']['tmp_name'])) {
            $errors[] = 'Please select a PDF file to upload.';
        } else {
            $file     = $_FILES['exam_file'];
            $origName = $file['name'];
            $tmpPath  = $file['tmp_name'];
            $size     = $file['size'];
            $err      = $file['error'];

            if ($err !== UPLOAD_ERR_OK) {
                $errors[] = 'File upload error (code ' . $err . '). Max size: ' . formatBytes(MAX_UPLOAD_BYTES) . '.';
            } elseif ($size > MAX_UPLOAD_BYTES) {
                $errors[] = 'File is too large. Maximum allowed: ' . formatBytes(MAX_UPLOAD_BYTES) . '.';
            } else {
                // Verify PDF by magic bytes
                $handle = fopen($tmpPath, 'rb');
                $magic  = fread($handle, 5);
                fclose($handle);
                if (strpos($magic, '%PDF-') !== 0) {
                    $errors[] = 'Only valid PDF files are accepted.';
                }
                // Also check extension
                if (strtolower(pathinfo($origName, PATHINFO_EXTENSION)) !== 'pdf') {
                    $errors[] = 'File must have a .pdf extension.';
                }
            }
        }

        if (empty($errors)) {
            $adminId  = (int) $_SESSION['admin_id'];
            $slug     = safeFilename(strtolower(str_replace(' ', '_', $title)));
            $unique   = uniqid('exam_', true);
            $filename = $slug . '_form' . $form . '_' . $examType . '_' . $year . '_' . $unique . '.pdf';
            $destPath = UPLOAD_DIR . $filename;

            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0750, true);

            if (move_uploaded_file($tmpPath, $destPath)) {
                $db   = getDB();
                $stmt = $db->prepare(
                    'INSERT INTO examinations (title,form,exam_type,year,file_name,file_path,file_size,uploaded_by)
                     VALUES (?,?,?,?,?,?,?,?)'
                );
                $stmt->execute([$title, $form, $examType, $year, $origName, $filename, $size, $adminId]);
                setFlash('success', 'Examination "' . $title . '" uploaded successfully!');
                header('Location: /aatol/admin/dashboard.php');
                exit;
            } else {
                $errors[] = 'Failed to save file. Check server permissions.';
            }
        }
    }
}

$name = $_SESSION['admin_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Exam – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard-wrap">

  <div class="sidebar-overlay"></div>

  <aside class="sidebar admin">
    <div class="sidebar-logo">
      <div class="s-icon"><i class="fas fa-cogs"></i></div>
      <div class="s-text">AATOL <small>Admin Panel</small></div>
    </div>
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= strtoupper(substr($name,0,1)) ?></div>
      <div>
        <div class="sidebar-user-name"><?= h($name) ?></div>
        <div class="sidebar-user-role">Administrator</div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <div class="sidebar-section-label">Management</div>
      <a class="nav-item" href="/aatol/admin/dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
      <a class="nav-item active" href="/aatol/admin/upload.php"><i class="fas fa-cloud-upload-alt"></i> Upload Exam</a>
      <a class="nav-item" href="/aatol/admin/stats.php"><i class="fas fa-chart-bar"></i> Statistics</a>
    </nav>
    <div class="sidebar-footer">
      <a href="/aatol/admin/logout.php" class="sidebar-logout">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </aside>

  <div class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button class="topbar-menu-btn"><i class="fas fa-bars"></i></button>
        <span class="topbar-title">Upload Examination</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-user-chip">
          <span class="chip-dot"></span><?= h($name) ?>
        </div>
      </div>
    </header>

    <main class="page-body">
      <div class="page-header">
        <h1 class="page-title">Upload Examination</h1>
        <p class="page-subtitle">Add a new past examination paper (PDF only, max <?= formatBytes(MAX_UPLOAD_BYTES) ?>)</p>
      </div>

      <div class="card" style="max-width:680px">
        <div class="card-header">
          <i class="fas fa-cloud-upload-alt" style="color:var(--green)"></i>
          <strong style="font-family:var(--font-head)">New Examination</strong>
        </div>
        <div class="card-body">
          <?php if ($errors): ?>
            <div class="flash-msg flash-error">
              <span><?= implode('<br>', array_map('h', $errors)) ?></span>
              <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
          <?php endif; ?>

          <form method="POST" enctype="multipart/form-data">
            <?= csrfField() ?>

            <div class="form-group">
              <label class="form-label" for="title">Examination Title</label>
              <input type="text" id="title" name="title" class="form-control"
                     value="<?= h($values['title']) ?>"
                     placeholder="e.g. Mathematics Form 4 NECTA 2023" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="form">Examination Form</label>
                <select id="form" name="form" class="form-control" required>
                  <?= formOptions($values['form']) ?>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="exam_type">Exam Type</label>
                <select id="exam_type" name="exam_type" class="form-control" required>
                  <?= typeOptions($values['examType'] ?? '') ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="year">Year</label>
              <input type="number" id="year" name="year" class="form-control"
                     value="<?= h($values['year']) ?>"
                     min="<?= YEAR_MIN ?>" max="<?= YEAR_MAX ?>"
                     placeholder="e.g. <?= YEAR_MAX ?>" required>
              <span class="form-hint">Year must be between <?= YEAR_MIN ?> and <?= YEAR_MAX ?>.</span>
            </div>

            <div class="form-group">
              <label class="form-label">Examination File (PDF)</label>
              <label class="upload-zone" for="exam_file_input">
                <input type="file" id="exam_file_input" name="exam_file" accept=".pdf,application/pdf">
                <i class="fas fa-file-pdf"></i>
                <div class="upload-zone-title">Click or drag &amp; drop PDF here</div>
                <div class="upload-zone-sub">Only PDF files are accepted</div>
                <div class="upload-zone-hint">Maximum file size: <?= formatBytes(MAX_UPLOAD_BYTES) ?></div>
              </label>
              <div id="file-preview" class="file-preview" style="display:none">
                <i class="fas fa-file-pdf"></i>
                <div class="file-preview-info">
                  <div class="file-preview-name" id="preview-name"></div>
                  <div class="file-preview-size" id="preview-size"></div>
                </div>
                <button type="button" class="file-preview-remove" id="remove-file">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>

            <div style="display:flex; gap:.75rem; margin-top:1rem">
              <button type="submit" class="btn btn-success btn-lg" style="flex:1">
                <i class="fas fa-cloud-upload-alt"></i> Upload Examination
              </button>
              <a href="/aatol/admin/dashboard.php" class="btn btn-ghost btn-lg">
                Cancel
              </a>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="/aatol/assets/js/main.js"></script>
</body>
</html>
