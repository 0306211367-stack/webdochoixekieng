<?php
require_once("includes/auth_admin.php");
require('../db/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $name = $_POST['name'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    // Xử lý ảnh upload
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/categories/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . '-' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    }

    // Thêm vào database
    $sql_str = "INSERT INTO `categories` (`name`, `slug`, `image`, `status`) 
                VALUES ('$name', '$slug', '$imageName', 'Active')";
    mysqli_query($conn, $sql_str);

    // Chuyển hướng về trang quản lý danh mục
    header("Location: quanlydanhmuc.php");
    exit;
}

require('includes/header.php');
?>

<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Thêm mới danh mục sản phẩm</h1>
                        </div>
                        <form class="user" method="post" action="" enctype="multipart/form-data">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user"
                                    id="name" name="name" placeholder="Tên danh mục" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hình ảnh cho danh mục</label>
                                <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png">
                            </div>
                            <button class="btn btn-primary">Tạo mới</button>
                        </form>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>