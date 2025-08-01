<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
require('../db/conn.php');

// Xử lý form khi submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $error = "Tên thương hiệu không được để trống.";
    } else {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        // Kiểm tra slug đã tồn tại chưa
        $check_sql = "SELECT id FROM brands WHERE slug = '$slug'";
        $check_result = mysqli_query($conn, $check_sql);
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Thương hiệu đã tồn tại, vui lòng chọn tên khác.";
        } else {
            $sql_str = "INSERT INTO `brands` (`name`, `slug`, `status`) 
                        VALUES ('$name', '$slug', 'Active')";
            mysqli_query($conn, $sql_str);
            header("Location: danhsachthuonghieu.php");
            exit();
        }
    }
}

require('includes/header.php');
?>

<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
            <div class="row">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Thêm mới thương hiệu</h1>
                        </div>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form class="user" method="post" action="">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user"
                                    name="name" placeholder="Tên thương hiệu" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Tạo mới</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>