<?php
session_start();

// Xóa tất cả các biến trong session
$_SESSION = [];

// Hủy session (trong trường hợp còn cookie)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hủy phiên làm việc
session_destroy();

// Chuyển hướng về trang đăng nhập
header("Location: dangnhap.php");
exit;
