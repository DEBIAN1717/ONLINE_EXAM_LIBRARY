<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireAdmin();

$db   = getDB();
$name = $_SESSION['admin_name'] ?? 'Admin';

// Stats
$totalExams    = (int) $db->query('SELECT COUNT(*) FROM examinations')->fetchColumn();
$totalStudents = (int) $db->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalDownloads= (int) $db->query('SELECT SUM(download_count) FROM examinations')->fetchColumn();

// Recent exams (last 20)
$exams = $db->query(
    'SELECT e.id, e.title, e.form, e.exam_type, e.year, e.file_size, e.download_count, e.created_at,
            CONCAT(a.first_name," ",a.last_name) AS uploaded_by
     FROM examinations e JOIN admins a ON e.uploaded_by=a.id
     ORDER BY e.created_at DESC LIMIT 20'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard-wrap">

  <div class="sidebar-overlay"></div>

  <!-- Admin Sidebar -->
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
      <a class="nav-item active" href="/aatol/admin/dashboard.php">
        <i class="fas fa-th-large"></i> Dashboard
      </a>
      <a class="nav-item" href="/aatol/admin/upload.php">
        <i class="fas fa-cloud-upload-alt"></i> Upload Exam
      </a>
      <a class="nav-item" href="/aatol/admin/stats.php">
        <i class="fas fa-chart-bar"></i> Statistics
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="/aatol/admin/logout.php" class="sidebar-logout">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button class="topbar-menu-btn"><i class="fas fa-bars"></i></button>
        <span class="topbar-title">Dashboard</span>
      </div>
      <div class="topbar-right">
        <a href="/aatol/admin/upload.php" class="btn btn-success btn-sm">
          <i class="fas fa-plus"></i> Upload Exam
        </a>
        <div class="topbar-user-chip">
          <span class="chip-dot"></span>
          <?= h($name) ?>
        </div>
      </div>
    </header>

    <main class="page-body">
      <?= renderFlash() ?>

      <div class="page-header">
        <h1 class="page-title">Welcome back, <?= h(explode(' ', $name)[0]) ?></h1>
        <p class="page-subtitle">Manage examinations and monitor student activity</p>
      </div>

      <!-- Stats -->
      <div class="grid-3 mb-4">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($totalExams) ?></div>
            <div class="stat-label">Total Examinations</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-users"></i></div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($totalStudents) ?></div>
            <div class="stat-label">Registered Students</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-download"></i></div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($totalDownloads) ?></div>
            <div class="stat-label">Total Downloads</div>
          </div>
        </div>
      </div>

      <!-- Exams Table -->
      <div class="card">
        <div class="card-header">
          <i class="fas fa-file-alt" style="color:var(--blue)"></i>
          <strong style="font-family:var(--font-head)">All Examinations</strong>
          <span class="badge badge-form" style="margin-left:auto"><?= $totalExams ?></span>
        </div>
        <div class="card-body" style="padding:0">
          <?php if (empty($exams)): ?>
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <h3>No Examinations Yet</h3>
              <p>Upload your first examination to get started.</p>
              <a href="/aatol/admin/upload.php" class="btn btn-primary mt-2">
                <i class="fas fa-plus"></i> Upload Exam
              </a>
            </div>
          <?php else: ?>
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Form</th>
                    <th>Type</th>
                    <th>Year</th>
                    <th>Size</th>
                    <th>Downloads</th>
                    <th>Uploaded</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($exams as $i => $exam): ?>
                    <tr>
                      <td class="text-muted" style="font-size:.8rem"><?= $i+1 ?></td>
                      <td><strong><?= h($exam['title']) ?></strong></td>
                      <td><span class="badge badge-form">Form <?= h($exam['form']) ?></span></td>
                      <td><span class="badge <?= examTypeBadgeClass($exam['exam_type']) ?>"><?= examTypeLabel($exam['exam_type']) ?></span></td>
                      <td><?= h($exam['year']) ?></td>
                      <td class="text-muted" style="font-size:.82rem"><?= formatBytes((int)$exam['file_size']) ?></td>
                      <td>
                        <span style="font-weight:700;color:var(--blue)"><?= number_format($exam['download_count']) ?></span>
                      </td>
                      <td class="text-muted" style="font-size:.8rem"><?= date('d M Y', strtotime($exam['created_at'])) ?></td>
                      <td>
                        <form method="POST" action="/aatol/admin/delete.php" style="display:inline">
                          <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                          <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
                          <button type="submit" class="btn btn-danger btn-sm delete-exam-btn">
                            <i class="fas fa-trash"></i> Delete
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="/aatol/assets/js/main.js"></script>
</body>
</html>
