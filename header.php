<?php
require_once __DIR__ . '/functions.php';
start_session_once();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>

  <!-- CSS & Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root {
  --mint-1:#f9fffb;
  --mint-2:#e8fff4;
  --mint-3:#d0ffe7;
  --mint-4:#b8f7d8;
  --mint-dark:#1b3c29;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg, #f9fffb 0%, #f0fdf4 100%);
  color: var(--mint-dark);
}

/* NAVBAR */
.navbar {
  background: linear-gradient(135deg, var(--mint-3), var(--mint-4));
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
}
.navbar-brand {
  color: #1b3c29 !important;
  font-weight: 700;
  font-size: 1.3rem;
}

/* SIDEBAR */
.sidebar {
  width: 240px;
  background: #ffffffaa;
  backdrop-filter: blur(10px);
  border-right: 1px solid #dff5e8;
  position: fixed;
  top: 56px;
  left: 0;
  bottom: 0;
  padding: 18px 14px;
}
.sidebar a {
  display: block;
  padding: 10px 12px;
  border-radius: 12px;
  font-weight: 500;
  color: #1b3c29;
  margin-bottom: 6px;
  transition: .2s;
}
.sidebar a:hover,
.sidebar a.active {
  background: var(--mint-3);
  color: #1b3c29;
  transform: translateX(3px);
}

/* MAIN */
.main {
  padding: 28px;
}
body.logged-in .main {
  margin-left: 260px;
}

/* CARD */
.card {
  border: none;
  border-radius: 18px;
  background: #ffffffcc;
  backdrop-filter: blur(6px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
  transition: .25s;
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
}

/* BUTTONS */
.btn-primary {
  background: linear-gradient(135deg, var(--mint-3), var(--mint-4));
  border: none;
  color: var(--mint-dark);
  font-weight: 600;
}
.btn-primary:hover {
  background: linear-gradient(135deg, var(--mint-2), var(--mint-3));
  color: #1b3c29;
}

.btn-outline-primary {
  border-radius: 10px;
  border-color: var(--mint-3);
  color: var(--mint-dark);
}
.btn-outline-primary:hover {
  background: var(--mint-3);
  color: #1b3c29;
}

/* BADGES (pastel trạng thái) */
.badge-round {
  border-radius: 30px;
  padding: 0.4rem 0.7rem;
  font-size: 0.78rem;
  font-weight: 600;
}
.status-pending   { background:#fff6cd; color:#795d00; }
.status-progress  { background:#cdefff; color:#004b6b; }
.status-completed { background:#cdf6d3; color:#0f5f2a; }

/* TABLE */
.table thead {
  background: #e9fff3;
}
.table-hover tbody tr:hover {
  background: #e3f7ec;
}

/* AUTH FORMS (login/register) */
.auth-wrapper {
  min-height: calc(100vh - 56px);
}
.auth-card {
  width: 420px;
}
</style>
</head>

<body class="<?= is_logged_in() ? 'logged-in' : '' ?>">
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-check2-square me-2"></i><?= e(APP_NAME) ?>
    </a>
    <div class="d-flex ms-auto align-items-center">
      <?php if (is_logged_in()): $u = current_user(); ?>
        <span class="text-white me-3">👋 Hi, <strong><?= e($u['username']) ?></strong></span>
        <a class="btn btn-light btn-sm" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Đăng xuất
        </a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm me-2" href="login.php">Đăng nhập</a>
        <a class="btn btn-light btn-sm" href="register.php">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php if (is_logged_in()): ?>
<aside class="sidebar">
  <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>">
    <i class="bi bi-grid me-2"></i>Dashboard
  </a>
  <a href="task_create.php" class="<?= basename($_SERVER['PHP_SELF'])==='task_create.php'?'active':'' ?>">
    <i class="bi bi-plus-circle me-2"></i>Thêm công việc
  </a>
  <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>">
    <i class="bi bi-folder2-open me-2"></i>Danh mục
  </a>
</aside>
<?php endif; ?>

<main class="main">
