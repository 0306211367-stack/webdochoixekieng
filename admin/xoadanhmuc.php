<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin

$delid = $_GET['id'];

require('../db/conn.php');

$sql_str = "delete from categories where id=$delid";
mysqli_query($conn, $sql_str);

header("location: quanlydanhmuc.php");

