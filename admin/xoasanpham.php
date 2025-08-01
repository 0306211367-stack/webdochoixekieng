<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin

$delid = $_GET['id'];

require('../db/conn.php');
// Tìm và xóa các hình ảnh của sản phẩm
$sql1 = "select images from products where id=$delid";
$rs = mysqli_query($conn, $sql1);
$row = mysqli_fetch_assoc($rs);

// Danh sách các ảnh
$images_arr = explode(';', $row['images']);

// Xóa các ảnh trong thư mục lưu
foreach($images_arr as $img){
    unlink($img);
}

// Xóa sản phẩm khỏi cơ sở dữ liệu
$sql_str = "delete from products where id=$delid";
mysqli_query($conn, $sql_str);

header("location: danhsachsanpham.php");

