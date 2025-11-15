<?php
require_once __DIR__ . '/init.php';
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';

    if ($username === '') $errors[] = 'Vui lòng nhập username.';
    if ($password === '') $errors[] = 'Vui lòng nhập mật khẩu.';
    if ($password !== $confirm) $errors[] = 'Mật khẩu nhập lại không khớp.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if (!$errors) {
        $pdo = getPDO();
        $st = $pdo->prepare('SELECT id FROM users WHERE username = :u OR (email IS NOT NULL AND email = :e)');
        $st->execute([':u' => $username, ':e' => $email ?: null]);
        if ($st->fetch()) {
            $errors[] = 'Username hoặc email đã được sử dụng.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $st = $pdo->prepare('INSERT INTO users(username,password,email) VALUES(:u,:p,:e)');
            $st->execute([':u'=>$username, ':p'=>$hash, ':e'=>$email ?: null]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

include __DIR__ . '/header.php';
?>

<div class="auth-wrapper d-flex justify-content-center align-items-start">
  <div class="card auth-card p-4 mt-4">
    <h3 class="mb-3 fw-semibold text-center">Tạo tài khoản</h3>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?>
            <li><?= e($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <div class="mb-3">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" required value="<?= e($username) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Email (tùy chọn)</label>
        <input type="email" name="email" class="form-control" value="<?= e($email) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Mật khẩu *</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Nhập lại mật khẩu *</label>
        <input type="password" name="confirm" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100 mb-2">Đăng ký</button>
      <a href="login.php" class="btn btn-outline-secondary w-100">Đã có tài khoản</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
