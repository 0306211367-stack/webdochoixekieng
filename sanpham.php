<?php
session_start();
$is_homepage = false;

require_once('./db/conn.php');

// Kiểm tra nút thêm vào giỏ được nhấn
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
    if (!$isFound) {  // Nếu sản phẩm chưa có trong giỏ hàng
        $sql_str = "select * from products where id = $id";
        $result = mysqli_query($conn, $sql_str);
        $product = mysqli_fetch_assoc($result);
        $product['qty'] = $qty;
        $cart[] = $product;
    }

    $_SESSION['cart'] = $cart;
}

require_once('components/header.php');

$idsp = $_GET['id'];
$sql_str = "select * from products where id=$idsp";
$result = mysqli_query($conn, $sql_str);
$row = mysqli_fetch_assoc($result);
$anh_arr = explode(';', $row['images']);
?>

<section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>
                        <?= $row['name'] ?>
                    </h2>
                    <div class="breadcrumb__option">
                        <a href="./trangchu.php">Trang chủ</a>
                        <a href="./cuahang.php">Sản phẩm</a>
                        <span>
                            <?= $row['name'] ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-details spad">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 col-md-6">
                <div class="product__details__pic">
                    <div class="product__details__pic__item">
                        <img class="product__details__pic__item--large" src="<?= "admin/" . $anh_arr[0] ?>"
                            alt="<?= $row['name'] ?>">
                    </div>
                    <div class="product__details__pic__slider owl-carousel">
                        <?php
                        for ($i = 0; $i < count($anh_arr); $i++) {
                        ?>
                            <img data-imgbigurl="<?= "admin/" . $anh_arr[$i] ?>"
                                src="<?= "admin/" . $anh_arr[$i] ?>">
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="product__details__text">
                    <h3>
                        <?= $row['name'] ?>
                    </h3>
                    <div class="product__details__rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                        <span>(18 đánh giá)</span>
                    </div>
                    <div class="product__details__price">
                        <span class="old"><?= number_format($row['price'], 0, '', '.') . " VNĐ" ?></span>
                    </div>
                    <p>
                        <?= $row['summary'] ?>
                    </p>

                    <form method="post">
                        <div class="product__details__quantity">
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" value="1">
                                    <input type="hidden" value="1" name="qty">
                                </div>
                                <input type="hidden" name="pid" value="<?= $idsp ?>">
                            </div>
                        </div>
                        <button class="primary-btn" name="atcbtn">Thêm vào giỏ hàng</button>
                    </form>
                    <ul>
                        <li><b>Tình trạng:</b> <span>Còn hàng</span></li>
                        <li><b>Vận chuyển:</b> <span>giao hàng trong 1 ngày</span></li>
                        <li><b>Trọng lượng:</b> <span>0.5 kg</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="product__details__tab">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab"
                                aria-selected="true">Mô tả</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="product__details__tab__desc">
                                <h6>Thông tin sản phẩm</h6>
                                <?= $row['description'] ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Các sản phẩm liên quan -->
<section class="related-product">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title related__product__title">
                    <h2>Các sản phẩm liên quan</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            //Tìm các sản phẩm liên quan cùng category_id với sản phẩm này
            $dmid = $row['category_id'];
            $sql2 = "select * from products where category_id=$dmid  and id <> $idsp";
            $result2 = mysqli_query($conn, $sql2);
            while ($row2 = mysqli_fetch_assoc($result2)) {
                $arrs = explode(";", $row2["images"]);
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="<?= "admin/" . $arrs[0] ?>">
                            <ul class="product__item__pic__hover">
                                <li><a href="#"><i class="fa fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6><a href="sanpham.php?id=<?= $row2['id'] ?>"><?= $row2['name'] ?></a></h6>
                            <h5><?= $row2['disscounted_price'] ?></h5>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php require_once('components/footer.php'); ?>