<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
require('../db/conn.php');

// Xử lý update trước khi xuất giao diện
$id = intval($_GET['id'] ?? 0);

if (isset($_POST['name'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone', address='$address', type='$type' WHERE id=$id");
    header("Location: quanlynguoidung.php");
    exit;
}

// Lấy thông tin người dùng để hiển thị form
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $id"));

require('includes/header.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Sửa thông tin người dùng</h2>
        <form method="post">
            <div class="mb-3">
                <label>Tên</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>
            <div class="mb-3">
                <label>Địa chỉ</label>
                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address']) ?>">
            </div>
            <div class="mb-3">
                <label>Loại tài khoản</label>
                <select name="type" class="form-control">
                    <option value="user" <?= $user['type'] == 'user' ? 'selected' : '' ?>>Người dùng</option>
                    <option value="admin" <?= $user['type'] == 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            <a href="quanlynguoidung.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</body>
</html>

<?php require('includes/footer.php'); ?>
