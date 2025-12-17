<?php
// quản lý session
// quản lý đăng nhập
// theo dõi thông tin trải nghiệm người dùng
// hoạt động của cookies ([key => value]): lưu cookies trên máy
// - quản lý cookies: setcookie()
// - lấy giá trị cookies: $_COOKIE
// - cú pháp đầy đủ

////// setcookie(name, value, expires, path, domain, secure, httponly);

// Cách viết hiện đại
setcookie('username', 'Nguyễn Văn A', [
    'expires' => time() + 3600, // Có giá trị trong 1 giờ
    'path' => '/Testcookies',
    'secure' => true,
    'httponly' => true,
]);

if (isset($_COOKIE['username'])) {
    echo "Xin chào bạn " . htmlspecialchars($_COOKIE['username']);
} else {
    echo "Không có cookies!";
}
?>
