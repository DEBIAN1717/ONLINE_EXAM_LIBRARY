<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireStudent();

$db   = getDB();
$name = $_SESSION['student_name'] ?? 'Student';

// ---- Filter inputs
$fForm = isset($_GET['form'])      ? (int) $_GET['form']      : 0;
$fType = isset($_GET['exam_type']) ? trim($_GET['exam_type'])  : '';
$fYear = isset($_GET['year'])      ? (int) $_GET['year']       : 0;
$filtered = ($fForm > 0 && $fType !== '' && $fYear > 0);

// ---- Build query
$sql    = 'SELECT id, title, form, exam_type, year, file_size, download_count, created_at FROM examinations WHERE 1=1';
$params = [];

if ($filtered) {
    $sql    .= ' AND form = ? AND exam_type = ? AND year = ?';
    $params  = [$fForm, $fType, $fYear];
}

$sql .= ' ORDER BY year DESC, created_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$exams = $stmt->fetchAll();

// ---- Available years for dropdown
$yearsStmt = $db->query('SELECT DISTINCT year FROM examinations ORDER BY year DESC');
$availableYears = $yearsStmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Library – AATOL</title>
  <link rel="stylesheet" href="/aatol/assets/css/main.css">
  <link rel="stylesheet" href="/aatol/assets/css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard-wrap">

  <!-- Sidebar overlay -->
  <div class="sidebar-overlay"></div>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="s-icon"><i class="fas fa-book-open"></i></div>
      <div class="s-text">AATOL <small>Student Portal</small></div>
    </div>
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= strtoupper(substr($name, 0, 1)) ?></div>
      <div>
        <div class="sidebar-user-name"><?= h($name) ?></div>
        <div class="sidebar-user-role">Student</div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <div class="sidebar-section-label">Navigation</div>
      <a class="nav-item active" href="/aatol/student/dashboard.php">
        <i class="fas fa-th-large"></i> Examination Library
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="/aatol/student/logout.php" class="sidebar-logout">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </aside>

  <!-- Main -->
  <div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="topbar-menu-btn"><i class="fas fa-bars"></i></button>
        <span class="topbar-title">Examination Library</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-user-chip">
          <span class="chip-dot"></span>
          <?= h($name) ?>
        </div>
      </div>
    </header>

    <!-- Content -->
    <main class="page-body">
      <?= renderFlash() ?>

      <div class="page-header">
        <h1 class="page-title">Past Examination Papers</h1>
        <p class="page-subtitle">
          <?= count($exams) ?> examination<?= count($exams) !== 1 ? 's' : '' ?>
          <?= $filtered ? 'matching your filter' : 'available' ?>
        </p>
      </div>

      <!-- Filter Bar -->
      <form id="filter-form" method="GET" class="filter-bar">
        <div class="filter-field">
          <span class="filter-label"><i class="fas fa-layer-group"></i> Form</span>
          <select name="form" class="filter-select">
            <option value="">All Forms</option>
            <?php for ($f=1;$f<=6;$f++): ?>
              <option value="<?=$f?>" <?=$fForm===$f?'selected':''?>>Form <?=$f?></option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="filter-field">
          <span class="filter-label"><i class="fas fa-tag"></i> Exam Type</span>
          <select name="exam_type" class="filter-select">
            <option value="">All Types</option>
            <option value="necta"  <?=$fType==='necta' ?'selected':''?>>NECTA</option>
            <option value="mock"   <?=$fType==='mock'  ?'selected':''?>>Mock Exam</option>
            <option value="normal" <?=$fType==='normal'?'selected':''?>>Normal Exam</option>
          </select>
        </div>

        <div class="filter-field">
          <span class="filter-label"><i class="fas fa-calendar-alt"></i> Year</span>
          <select name="year" class="filter-select">
            <option value="">All Years</option>
            <?php for ($y = YEAR_MAX; $y >= YEAR_MIN; $y--):
              $has = in_array($y, $availableYears); ?>
              <option value="<?=$y?>" <?=$fYear===$y?'selected':''?>
                      <?= !$has ? 'style="color:var(--border)"':'' ?>>
                <?=$y?><?= !$has ? ' (none)':'' ?>
              </option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="filter-actions">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Filter
          </button>
          <?php if ($filtered): ?>
            <a href="/aatol/student/dashboard.php" class="btn btn-ghost filter-reset">
              <i class="fas fa-times"></i> Clear
            </a>
          <?php endif; ?>
        </div>
      </form>

      <!-- Exams Grid -->
      <?php if (empty($exams)): ?>
        <div class="empty-state">
          <i class="fas fa-folder-open"></i>
          <h3>No Examinations Found</h3>
          <p><?= $filtered ? 'No exams match your filter. Try different criteria.' : 'No examinations have been uploaded yet. Check back later.' ?></p>
        </div>
      <?php else: ?>
        <div class="exam-grid">
          <?php foreach ($exams as $exam): ?>
            <div class="exam-card">
              <div class="exam-card-top">
                <div class="exam-card-badges">
                  <span class="badge badge-form">Form <?= h($exam['form']) ?></span>
                  <span class="badge <?= examTypeBadgeClass($exam['exam_type']) ?>"><?= examTypeLabel($exam['exam_type']) ?></span>
                  <span class="badge badge-year"><?= h($exam['year']) ?></span>
                </div>
                <div class="exam-card-title"><?= h($exam['title']) ?></div>
                <div class="exam-card-meta">
                  <i class="fas fa-file-pdf" style="color:var(--red)"></i>
                  PDF &nbsp;•&nbsp; <?= formatBytes((int)$exam['file_size']) ?>
                </div>
              </div>
              <div class="exam-card-footer">
                <span class="exam-card-dl">
                  <i class="fas fa-download"></i> <?= number_format($exam['download_count']) ?> download<?= $exam['download_count'] != 1 ? 's' : '' ?>
                </span>
                <a href="/aatol/student/download.php?id=<?= $exam['id'] ?>"
                   class="btn btn-primary btn-sm">
                  <i class="fas fa-download"></i> Download
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<script src="/aatol/assets/js/main.js"></script>
<script src="/aatol/assets/js/validation.js"></script>
</body>
</html>
