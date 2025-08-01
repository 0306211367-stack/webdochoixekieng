<?php
session_start();
$is_homepage = false;

require_once('./db/conn.php');

// Kiểm tra nút thêm vào giỏ được nhấn
if (isset($_POST['atcbtn'])) {
    $id = $_POST['pid'];
    $qty = $_POST['qty'];
    $cart = $_SESSION['cart'] ?? [];
    $isFound = false;

    foreach ($cart as &$item) {
        if ($item['id'] == $id) {
            $item['qty'] += $qty;
            $isFound = true;
            break;
        }
    }

    if (!$isFound) {
        $sql_str = "SELECT * FROM products WHERE id = $id";
        $result = mysqli_query($conn, $sql_str);
        $product = mysqli_fetch_assoc($result);
        $product['qty'] = $qty;
        $cart[] = $product;
    }

    $_SESSION['cart'] = $cart;
}

require_once('components/header.php');
?>

<section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Shop Xe Kiểng Hoàng Lam</h2>
                    <div class="breadcrumb__option">
                        <a href="trangchu.php">Trang chủ</a>
                        <span>Cửa hàng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-5">
                <div class="sidebar">
                    <div class="sidebar__item">
                        <h4>Danh mục sản phẩm</h4>
                        <ul>
                            <?php
                            $sql_str = "SELECT * FROM categories ORDER BY name";
                            $result = mysqli_query($conn, $sql_str);
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <li><a href="#"><?= $row['name'] ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-md-7">
                <div class="product__discount">
                    <div class="section-title product__discount__title">
                        <h2>Giảm giá</h2>
                    </div>
                    <div class="row">
                        <div class="product__discount__slider owl-carousel">
                            <?php
                            $sql_str = "SELECT 
                                            products.id AS pid,
                                            products.name AS pname,
                                            categories.name AS cname,
                                            ROUND((price - disscounted_price)/price*100) AS discount,
                                            images,
                                            price,
                                            disscounted_price  
                                        FROM products
                                        JOIN categories ON products.category_id = categories.id
                                        ORDER BY discount DESC 
                                        LIMIT 6";
                            $result = mysqli_query($conn, $sql_str);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $anh_arr = explode(';', $row['images']);
                            ?>
                                <div class="col-lg-4">
                                    <div class="product__discount__item">
                                        <div class="product__discount__item__pic set-bg" data-setbg="<?= "admin/" . $anh_arr[0] ?>">
                                            <div class="product__discount__percent">-<?= $row['discount'] ?>%</div>
                                            <ul class="product__item__pic__hover gap-2">
                                                <!-- Yêu thích -->
                                                <li>
                                                    <button type="button"
                                                        class="btn btn-danger rounded-circle p-3 border-0 d-flex align-items-center justify-content-center favorite-btn"
                                                        style="width: 50px; height: 50px;"
                                                        data-id="<?= $row['pid'] ?>"
                                                        data-name="<?= htmlspecialchars($row['pname']) ?>"
                                                        data-img="<?= "admin/" . $anh_arr[0] ?>">
                                                        <i class="fa fa-heart text-white"></i>
                                                    </button>
                                                </li>
                                                <!-- Thêm vào giỏ -->
                                                <li>
                                                    <form method="post" style="display:inline;">
                                                        <input type="hidden" name="pid" value="<?= $row['pid'] ?>">
                                                        <input type="hidden" name="qty" value="1">
                                                        <button type="submit" name="atcbtn" class="btn btn-success rounded-circle p-3 border-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                            <i class="fa fa-shopping-cart text-white"></i>
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="product__discount__item__text">
                                            <span><?= $row['cname'] ?></span>
                                            <h5><a href="sanpham.php?id=<?= $row['pid'] ?>"><?= $row['pname'] ?></a></h5>
                                            <div class="prices">
                                                <span class="old" style="text-decoration: line-through; color: #999;">
                                                    <?= number_format($row['price'], 0, '', '.') ?> VNĐ
                                                </span>
                                                <span class="curr" style="font-weight: bold; color: #d10024; margin-left: 8px;">
                                                    <?= number_format($row['disscounted_price'], 0, '', '.') ?> VNĐ
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- Tất cả sản phẩm -->
                <?php
                $sql_str = "SELECT * FROM products ORDER BY name";
                $result = mysqli_query($conn, $sql_str);
                ?>
                <div class="filter__item">
                    <div class="col-lg-4 col-md-4">
                        <div class="filter__found">
                            <h6>Có <span><?= mysqli_num_rows($result) ?></span> sản phẩm</h6>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        $anh_arr = explode(';', $row['images']);
                    ?>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="product__item">
                                <div class="product__item__pic set-bg" data-setbg="<?= "admin/" . $anh_arr[0] ?>">
                                    <ul class="product__item__pic__hover gap-2">
                                        <!-- Yêu thích -->
                                        <li>
                                            <button type="button"
                                                class="btn btn-danger rounded-circle p-3 border-0 d-flex align-items-center justify-content-center favorite-btn"
                                                style="width: 50px; height: 50px;"
                                                data-id="<?= $row['id'] ?>"
                                                data-name="<?= htmlspecialchars($row['name']) ?>"
                                                data-img="<?= "admin/" . $anh_arr[0] ?>">
                                                <i class="fa fa-heart text-white"></i>
                                            </button>
                                        </li>
                                        <!-- Thêm vào giỏ -->
                                        <li>
                                            <form method="post" style="display:inline;">
                                                <input type="hidden" name="pid" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" name="atcbtn" class="btn btn-success rounded-circle p-3 border-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fa fa-shopping-cart text-white"></i>
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                <div class="product__item__text">
                                    <h6><a href="sanpham.php?id=<?= $row['id'] ?>"><?= $row['name'] ?></a></h6>
                                    <div class="prices">
                                        <span class="old" style="text-decoration: line-through; color: #999;">
                                            <?= number_format($row['price'], 0, '', '.') ?> VNĐ
                                        </span>
                                        <span class="curr" style="font-weight: bold; color: #d10024; margin-left: 8px;">
                                            <?= number_format($row['disscounted_price'], 0, '', '.') ?> VNĐ
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>
</section>
<?php require_once('components/footer.php'); ?>