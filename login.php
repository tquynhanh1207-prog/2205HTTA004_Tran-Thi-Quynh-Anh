<?php
require_once __DIR__ . '/init.php';
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = trim($_POST['username'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vui lòng nhập đầy đủ username và mật khẩu.';
    } else {
        $pdo = getPDO();
        $st = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $st->execute([':u' => $username]);
        $user = $st->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'         => (int)$user['id'],
                'username'   => $user['username'],
                'email'      => $user['email'],
                'created_at' => $user['created_at'],
            ];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Sai username hoặc mật khẩu.';
        }
    }
}

include __DIR__ . '/header.php';
?>

<div class="auth-wrapper d-flex justify-content-center align-items-start">
  <div class="card auth-card p-4 mt-4">
    <h3 class="mb-3 fw-semibold text-center">Đăng nhập</h3>

    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success">Đăng ký thành công, vui lòng đăng nhập.</div>
    <?php endif; ?>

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
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required value="<?= e($username) ?>">
      </div>

      <div class="mb-4">
        <label class="form-label">Mật khẩu</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100 mb-2">Đăng nhập</button>
      <a href="register.php" class="btn btn-outline-secondary w-100">Tạo tài khoản mới</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
