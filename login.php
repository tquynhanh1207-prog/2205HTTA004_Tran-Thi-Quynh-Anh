<?php
// Bắt đầu session để lưu thông tin đăng nhập
session_start();

$message = "";

// Khi người dùng bấm nút "Đăng nhập"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Demo: tài khoản cố định
    $user_demo = "admin";
    $pass_demo = "123456";

    if ($username === $user_demo && $password === $pass_demo) {
        $_SESSION['username'] = $username;
        header("Location: index.php"); // Chuyển sang trang chủ
        exit();
    } else {
        $message = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
      margin: 0;
    }
    .login-container {
      background: white;
      padding: 24px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 320px;
    }
    h2 { text-align: center; color: #ff6600; }
    .form-group { margin-bottom: 16px; }
    label { display: block; margin-bottom: 6px; font-size: 14px; }
    input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
    button {
      width: 100%;
      padding: 10px;
      background: #ff6600;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover { background: #e65c00; }
    .message { margin-top: 10px; text-align: center; color: red; }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Đăng nhập</h2>
    <form method="post" action="">
      <div class="form-group">
        <label for="username">Tài khoản:</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="password">Mật khẩu:</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit">Đăng nhập</button>
      <div class="message"><?php echo $message; ?></div>
    </form>
  </div>
</body>
</html>
