<?php
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

requireAdmin();

$db   = getDB();
$name = $_SESSION['admin_name'] ?? 'Admin';

// ---- Student stats
$totalStudents = (int) $db->query('SELECT COUNT(*) FROM students')->fetchColumn();
$maleCount     = (int) $db->query("SELECT COUNT(*) FROM students WHERE gender='male'"  )->fetchColumn();
$femaleCount   = (int) $db->query("SELECT COUNT(*) FROM students WHERE gender='female'")->fetchColumn();
$malePct    = $totalStudents > 0 ? round($maleCount   / $totalStudents * 100) : 0;
$femalePct  = $totalStudents > 0 ? round($femaleCount / $totalStudents * 100) : 0;

// ---- Download stats per exam (top 15)
$dlStmt = $db->query(
    'SELECT title, form, exam_type, year, download_count
     FROM examinations ORDER BY download_count DESC LIMIT 15'
);
$topExams = $dlStmt->fetchAll();
$maxDl    = $topExams ? max(array_column($topExams, 'download_count')) : 1;

// ---- Total downloads
$totalDownloads = (int) $db->query('SELECT SUM(download_count) FROM examinations')->fetchColumn();

// ---- Downloads by exam type
$typeStmt = $db->query(
    'SELECT exam_type, SUM(download_count) AS total FROM examinations GROUP BY exam_type'
);
$byType = [];
foreach ($typeStmt->fetchAll() as $row) $byType[$row['exam_type']] = (int) $row['total'];

// ---- Students registered per month (last 6 months)
$monthStmt = $db->query(
    'SELECT DATE_FORMAT(created_at, "%b %Y") AS month, COUNT(*) AS cnt
     FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY DATE_FORMAT(created_at, "%Y-%m") ORDER BY DATE_FORMAT(created_at, "%Y-%m")'
);
$studentMonths = $monthStmt->fetchAll();
$maxMonthCnt   = $studentMonths ? max(array_column($studentMonths, 'cnt')) : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistics – AATOL Admin</title>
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
      <a class="nav-item" href="/aatol/admin/upload.php"><i class="fas fa-cloud-upload-alt"></i> Upload Exam</a>
      <a class="nav-item active" href="/aatol/admin/stats.php"><i class="fas fa-chart-bar"></i> Statistics</a>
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
        <span class="topbar-title">Statistics &amp; Analytics</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-user-chip">
          <span class="chip-dot"></span><?= h($name) ?>
        </div>
      </div>
    </header>

    <main class="page-body">
      <?= renderFlash() ?>

      <div class="page-header">
        <h1 class="page-title">Statistics &amp; Analytics</h1>
        <p class="page-subtitle">Overview of downloads and student registrations</p>
      </div>

      <!-- Overview stats -->
      <div class="grid-4 mb-4">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-users"></i></div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($totalStudents) ?></div>
            <div class="stat-label">Total Students</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-mars"></i></div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($maleCount) ?></div>
            <div class="stat-label">Male Students</div>
          </div>
        </div>
        <div class="stat-card" style="--stat-color:var(--red)">
          <div class="stat-icon orange" style="background:var(--red-light); color:var(--red)">
            <i class="fas fa-venus"></i>
          </div>
          <div class="stat-info">
            <div class="stat-value"><?= number_format($femaleCount) ?></div>
            <div class="stat-label">Female Students</div>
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

      <div class="grid-2 mb-4">

        <!-- Gender pie -->
        <div class="chart-card">
          <div class="chart-title"><i class="fas fa-users" style="color:var(--blue)"></i> Students by Gender</div>
          <div class="donut-wrap">
            <div class="donut-item">
              <div class="donut-circle male" style="--pct:<?= $malePct ?>">
                <div style="width:70px;height:70px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                  <div class="donut-pct" style="color:var(--blue)"><?= $malePct ?>%</div>
                </div>
              </div>
              <div class="donut-name" style="color:var(--blue)">
                <i class="fas fa-mars"></i> Male (<?= number_format($maleCount) ?>)
              </div>
            </div>
            <div style="font-size:2rem;color:var(--border)">/</div>
            <div class="donut-item">
              <div class="donut-circle female" style="--pct:<?= $femalePct ?>">
                <div style="width:70px;height:70px;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                  <div class="donut-pct" style="color:#FF6584"><?= $femalePct ?>%</div>
                </div>
              </div>
              <div class="donut-name" style="color:#FF6584">
                <i class="fas fa-venus"></i> Female (<?= number_format($femaleCount) ?>)
              </div>
            </div>
          </div>
        </div>

        <!-- Downloads by type -->
        <div class="chart-card">
          <div class="chart-title"><i class="fas fa-download" style="color:var(--orange)"></i> Downloads by Exam Type</div>
          <?php foreach (['necta'=>'NECTA','mock'=>'Mock','normal'=>'Normal'] as $t => $label):
            $cnt  = $byType[$t] ?? 0;
            $pct  = $totalDownloads > 0 ? round($cnt / $totalDownloads * 100) : 0;
          ?>
            <div class="bar-chart-item">
              <div class="bar-chart-label">
                <span><?= $label ?></span>
                <span><?= number_format($cnt) ?> (<?= $pct ?>%)</span>
              </div>
              <div class="bar-chart-bar">
                <div class="bar-chart-fill" data-width="<?= $pct ?>" style="width:0"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Top downloaded exams -->
      <div class="card mb-4">
        <div class="card-header">
          <i class="fas fa-fire" style="color:var(--orange)"></i>
          <strong style="font-family:var(--font-head)">Top Downloaded Examinations</strong>
        </div>
        <div class="card-body">
          <?php if (empty($topExams)): ?>
            <div class="empty-state" style="padding:2rem">
              <i class="fas fa-inbox"></i>
              <h3>No data yet</h3>
            </div>
          <?php else: ?>
            <?php foreach ($topExams as $exam):
              $pct = $maxDl > 0 ? round($exam['download_count'] / $maxDl * 100) : 0;
            ?>
              <div class="bar-chart-item" style="margin-bottom:1rem">
                <div class="bar-chart-label">
                  <span style="display:flex;align-items:center;gap:.5rem">
                    <span class="badge badge-form" style="font-size:.68rem">F<?= h($exam['form']) ?></span>
                    <span class="badge <?= examTypeBadgeClass($exam['exam_type']) ?>" style="font-size:.68rem"><?= examTypeLabel($exam['exam_type']) ?></span>
                    <span><?= h($exam['title']) ?></span>
                    <span class="badge badge-year" style="font-size:.68rem"><?= h($exam['year']) ?></span>
                  </span>
                  <strong style="color:var(--blue)"><?= number_format($exam['download_count']) ?></strong>
                </div>
                <div class="bar-chart-bar" style="height:8px">
                  <div class="bar-chart-fill" data-width="<?= $pct ?>" style="width:0"></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Monthly registrations -->
      <?php if (!empty($studentMonths)): ?>
      <div class="chart-card">
        <div class="chart-title"><i class="fas fa-user-plus" style="color:var(--green)"></i> New Student Registrations (Last 6 Months)</div>
        <?php foreach ($studentMonths as $row):
          $pct = $maxMonthCnt > 0 ? round($row['cnt'] / $maxMonthCnt * 100) : 0;
        ?>
          <div class="bar-chart-item">
            <div class="bar-chart-label">
              <span><?= h($row['month']) ?></span>
              <span><?= number_format($row['cnt']) ?></span>
            </div>
            <div class="bar-chart-bar">
              <div class="bar-chart-fill" data-width="<?= $pct ?>"
                   style="width:0; background:linear-gradient(90deg,var(--green),#34D399)"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </main>
  </div>
</div>

<script src="/aatol/assets/js/main.js"></script>
</body>
</html>
