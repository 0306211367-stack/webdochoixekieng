<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
    // Nếu chưa đăng nhập hoặc không phải admin thì redirect về trang chủ
    header("Location: ../dangnhap.php");
    exit;
}
