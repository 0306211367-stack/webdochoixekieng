<?php
session_start();
$is_homepage = true;

require_once('./db/conn.php');

if (isset($_POST['atcbtn'])) {
    $id = $_POST['pid'];
    $qty = $_POST['qty'];
    // Thêm sản phẩm vào giỏ hàng
    $cart = [];
    if (isset($_SESSION['cart'])) {
        $cart = $_SESSION['cart'];
    }
    $isFound = false;
    for ($i = 0; $i < count($cart); $i++) {
        if ($cart[$i]['id'] == $id) {
            $cart[$i]['qty'] += $qty;
            $isFound = true;
            break;
        }
    }
    if (!$isFound) {
        $sql_str = "select * from products where id = $id";
        $result = mysqli_query($conn, $sql_str);
        $product = mysqli_fetch_assoc($result);
        $product['qty'] = $qty;
        $cart[] = $product;
    }

    $_SESSION['cart'] = $cart;
}

require_once('components/header.php');
?>

<!-- Danh mục sản phẩm -->
<section class="categories">
    <div class="container">
        <div class="row">
            <div class="section-title">
                <h2>Danh mục sản phẩm</h2>
            </div>

            <div class="categories__slider owl-carousel">
                <?php
                $sql_str = "SELECT * FROM categories ORDER BY name";
                $result = mysqli_query($conn, $sql_str);
                while ($row = mysqli_fetch_assoc($result)) {
                    $slug = $row['slug'];
                    $imageFile = !empty($row['image']) ? $row['image'] : 'default.jpeg';
                    $imagePath = "admin/uploads/categories/" . $imageFile;
                ?>
                    <div class="col-lg-3">
                        <div class="categories__item set-bg" data-setbg="<?= htmlspecialchars($imagePath) ?>">
                            <h5><a href="#"><?= htmlspecialchars($row['name']) ?></a></h5>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Sản phẩm đặc trưng có bộ lọc -->
<section class="featured spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Sản phẩm đặc trưng</h2>
                </div>
                <div class="featured__controls">
                    <ul>
                        <li class="active" data-filter="*">All</li>
                        <?php
                        $sql_str = "select * from categories order by name";
                        $result = mysqli_query($conn, $sql_str);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <li data-filter=".<?= $row['slug'] ?>"><?= $row['name'] ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row featured__filter">
            <?php
            $sql_str = "select products.id as pid, products.name as pname, images, price,disscounted_price, categories.slug as cslug from products, categories where products.category_id=categories.id; ";
            $result = mysqli_query($conn, $sql_str);
            while ($row = mysqli_fetch_assoc($result)) {
                $anh_arr = explode(';', $row['images']);
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mix <?= $row['cslug'] ?>">
                    <div class="featured__item">
                        <div class="featured__item__pic set-bg" data-setbg="<?= "admin/" . $anh_arr[0] ?>">
                            <ul class="featured__item__pic__hover gap-2">
                                <!-- Yêu thích -->
                                <li>
                                    <button
                                        type="button"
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
                        <div class="featured__item__text">
                            <h6><a href="sanpham.php?id=<?= $row['pid'] ?>"><?= $row['pname'] ?></a></h6>
                            <div class="prices">
                                <span class="old"><?= number_format($row['price'], 0, '', '.') . " VNĐ" ?></span> -
                                <span class="curr"><?= number_format($row['disscounted_price'], 0, '', '.') . " VNĐ" ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Banner -->
<div class="banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="banner__pic">
                    <img src="img/banner/banner-1.jpg" alt="">
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="banner__pic">
                    <img src="img/banner/banner-2.jpg" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<section class="latest-product spad">
    <div class="container">
        <div class="row">
            <!-- Sản phẩm mới nhất -->
            <div class="col-lg-4 col-md-6">
                <div class="latest-product__text">
                    <h4>Sản phẩm mới nhất</h4>
                    <div class="latest-product__slider owl-carousel">
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sản phẩm được đánh giá hàng đầu -->
            <div class="col-lg-4 col-md-6">
                <div class="latest-product__text">
                    <h4>Sản phẩm được đánh giá hàng đầu</h4>
                    <div class="latest-product__slider owl-carousel">
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sản phẩm bán chạy -->
            <div class="col-lg-4 col-md-6">
                <div class="latest-product__text">
                    <h4>Sản phẩm bán chạy</h4>
                    <div class="latest-product__slider owl-carousel">
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                        <div class="latest-prdouct__slider__item">
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-1.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GẮP NHÔM CNC TQ6- AB 4VAL, PCX160</h6>
                                    <span>1.500.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-2.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>GÙ CARBON CARO ĐỎ GH-RACING - VARIO/ AB/SHVN</h6>
                                    <span>300.000</span>
                                </div>
                            </a>
                            <a href="#" class="latest-product__item">
                                <div class="latest-product__item__pic">
                                    <img src="img/latest-product/lp-3.jpg" alt="">
                                </div>
                                <div class="latest-product__item__text">
                                    <h6>Bao tay TBT</h6>
                                    <span>150.000</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php

require_once('components/footer.php');
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const favoriteButtons = document.querySelectorAll(".favorite-btn");

        favoriteButtons.forEach(btn => {
            const productId = btn.dataset.id;
            const productName = btn.dataset.name;
            const productImage = btn.dataset.img;

            // Lần đầu: kiểm tra nếu đã có thì đánh dấu active
            const existingFavorites = JSON.parse(localStorage.getItem("favorites")) || [];
            if (existingFavorites.find(item => item.id === productId)) {
                btn.classList.add("active");
            }

            // Khi click
            btn.addEventListener("click", function() {
                // Đọc lại favorites mỗi lần click (đảm bảo mới nhất)
                let favorites = JSON.parse(localStorage.getItem("favorites")) || [];

                const exists = favorites.find(item => item.id === productId);
                if (!exists) {
                    favorites.push({
                        id: productId,
                        name: productName,
                        img: productImage
                    });

                    // Đánh dấu đã thêm
                    btn.classList.add("active");

                    // Lưu lại
                    localStorage.setItem("favorites", JSON.stringify(favorites));
                }
            });
        });
    });
</script>