<?php
session_start();
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
require('../db/conn.php');

$error = '';

// Xử lý khi submit form - PHẢI đặt trước mọi HTML hoặc require header.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $summary = mysqli_real_escape_string($conn, $_POST['sumary'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $price = floatval($_POST['giagoc'] ?? 0);
    $discount = floatval($_POST['giaban'] ?? 0);
    $category_id = intval($_POST['danhmuc'] ?? 0);
    $brand_id = intval($_POST['thuonghieu'] ?? 0);
    $status = 'Active';

    $check_category = mysqli_query($conn, "SELECT id FROM categories WHERE id = $category_id");
    $check_brand = mysqli_query($conn, "SELECT id FROM brands WHERE id = $brand_id");

    if (mysqli_num_rows($check_category) === 0) {
        $error = "Danh mục không tồn tại.";
    } elseif (mysqli_num_rows($check_brand) === 0) {
        $error = "Thương hiệu không tồn tại.";
    } elseif (empty($name)) {
        $error = "Tên sản phẩm không được để trống.";
    } else {
        $images = '';
        if (!empty($_FILES['anhs']['name'][0])) {
            foreach ($_FILES['anhs']['name'] as $index => $file_name) {
                $tmp_name = $_FILES['anhs']['tmp_name'][$index];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png'];
                if (in_array($ext, $allowed_exts)) {
                    $unique_name = uniqid() . $file_name;
                    $upload_path = "uploads/" . $unique_name;
                    if (move_uploaded_file($tmp_name, $upload_path)) {
                        $images .= $upload_path . ';';
                    }
                }
            }
            $images = rtrim($images, ';');
        }

        $sql = "INSERT INTO products 
            (name, slug, description, summary, stock, price, disscounted_price, images, category_id, brand_id, status) 
            VALUES 
            ('$name', '$slug', '$description', '$summary', $stock, $price, $discount, '$images', $category_id, $brand_id, '$status')";

        if (mysqli_query($conn, $sql)) {
            header('Location: danhsachsanpham.php');
            exit;
        } else {
            $error = "Lỗi CSDL: " . mysqli_error($conn);
        }
    }
}
?>

<?php require('includes/header.php'); ?>

<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
            <div class="row">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Thêm mới sản phẩm</h1>
                        </div>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form class="user" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user"
                                    name="name" placeholder="Tên sản phẩm" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Các hình ảnh cho sản phẩm</label>
                                <input type="file" class="form-control" name="anhs[]" multiple accept=".jpg,.jpeg,.png">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tóm tắt sản phẩm:</label>
                                <textarea name="sumary" class="form-control" placeholder="Nhập..."></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Mô tả sản phẩm:</label>
                                <textarea name="description" class="form-control" placeholder="Nhập..."></textarea>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-4 mb-sm-0">
                                    <input type="number" class="form-control" name="stock" placeholder="Số lượng nhập">
                                </div>
                                <div class="col-sm-4 mb-sm-0">
                                    <input type="number" class="form-control" name="giagoc" placeholder="Giá gốc">
                                </div>
                                <div class="col-sm-4 mb-sm-0">
                                    <input type="number" class="form-control" name="giaban" placeholder="Giá bán">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Danh mục:</label>
                                <select class="form-control" name="danhmuc" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    <?php
                                    $cats = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active' ORDER BY name");
                                    while ($cat = mysqli_fetch_assoc($cats)) {
                                        echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Thương hiệu:</label>
                                <select class="form-control" name="thuonghieu" required>
                                    <option value="">-- Chọn thương hiệu --</option>
                                    <?php
                                    $brands = mysqli_query($conn, "SELECT * FROM brands WHERE status='Active' ORDER BY name");
                                    while ($brand = mysqli_fetch_assoc($brands)) {
                                        echo "<option value='{$brand['id']}'>{$brand['name']}</option>";
                                    }
                                    ?>
                                </select>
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