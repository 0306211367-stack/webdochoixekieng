<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
// Lấy ID danh mục cần chỉnh sửa
$id = $_GET['id'];

// Kết nối CSDL
require('../db/conn.php');

// Lấy dữ liệu danh mục
$sql_str = "SELECT * FROM categories WHERE id=$id";
$res = mysqli_query($conn, $sql_str);
$cat = mysqli_fetch_assoc($res);

if (isset($_POST['btnUpdate'])) {
    $name = $_POST['name'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    // Kiểm tra có upload ảnh mới không
    if ($_FILES['image']['name']) {
        $file = $_FILES['image'];
        $filename = time() . '_' . basename($file['name']);
        $target_dir = "uploads/categories/";
        $target_file = $target_dir . $filename;

        // Tạo thư mục nếu chưa có
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Di chuyển file ảnh
        move_uploaded_file($file['tmp_name'], $target_file);

        // Cập nhật name, slug và image
        $sql_str2 = "UPDATE categories SET name='$name', slug='$slug', image='$filename' WHERE id=$id";
    } else {
        // Không đổi ảnh → chỉ cập nhật name và slug
        $sql_str2 = "UPDATE categories SET name='$name', slug='$slug' WHERE id=$id";
    }

    mysqli_query($conn, $sql_str2);
    header("location: quanlydanhmuc.php");
    exit;
} else {
    require('includes/header.php');
?>

<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
            <div class="row">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Cập nhật danh mục sản phẩm</h1>
                        </div>
                        <form class="user" method="post" enctype="multipart/form-data" action="#">
                            <div class="form-group">
                                <label>Tên danh mục</label>
                                <input type="text" class="form-control form-control-user" id="name" name="name"
                                    placeholder="Tên danh mục" value="<?= htmlspecialchars($cat['name']) ?>">
                            </div>

                            <div class="form-group">
                                <label>Hình ảnh hiện tại</label><br>
                                <?php if (!empty($cat['image'])): ?>
                                    <img src="uploads/categories/<?= $cat['image'] ?>" width="200" alt="Ảnh danh mục">
                                <?php else: ?>
                                    <p><i>Chưa có hình ảnh</i></p>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label>Thay ảnh mới (nếu muốn):</label>
                                <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png">
                            </div>

                            <button class="btn btn-primary" name="btnUpdate">Cập nhật</button>
                        </form>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    require('includes/footer.php');
}
?>
