<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
// Kết nối DB
require('../db/conn.php');

// Xử lý xóa
if (isset($_GET['xoa_id'])) {
    $xoa_id = intval($_GET['xoa_id']);
    mysqli_query($conn, query: "DELETE FROM users WHERE id = $xoa_id");
    header("Location: quanlynguoidung.php"); // reload lại trang
    exit;
}

require('includes/header.php');

// Lấy danh sách người dùng
$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Danh sách người dùng</h2>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Loại tài khoản</th>
                    <th>Địa chỉ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td>
                            <?= $row['type'] === 'admin' ? 'Quản trị viên' : 'Người dùng' ?>
                        </td>

                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td>
                            <a href="chinhsuanguoidung.php?id=<?= $row['id'] ?>" class="btn btn-warning">Sửa</a>
                            <a href="quanlynguoidung.php?xoa_id=<?= $row['id'] ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');">
                                Xóa
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<?php
require('includes/footer.php');
?>