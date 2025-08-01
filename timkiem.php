<?php
session_start();
$is_homepage = false;
require_once('components/header.php');

// Lấy từ khóa tìm kiếm
$tukhoa = isset($_GET['tukhoa']) ? trim($_GET['tukhoa']) : '';
$danhmuc = isset($_GET['danhmuc']) ? $_GET['danhmuc'] : '*';

?>

<section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Tìm kiếm sản phẩm</h2>
                    <div class="breadcrumb__option">
                        <a href="./trangchu.php">Trang chủ</a>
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
                            require('./db/conn.php');
                            $sql_str = "select * from categories order by name";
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
                <h3>Kết quả tìm kiếm</h3>
                <div class="filter__item">
                    <div class="row">
                        <?php
                        if ($danhmuc == '*') {
                            $sql_str = "select * from products where
        
                            name like '%$tukhoa%' 
                            or description like '%$tukhoa%'
                            or summary like '%$tukhoa%'
                        order by name";
                                            } else {
                                                $sql_str = "select * from products where
                            (category_id = $danhmuc)
                            and 
                            (name like '%$tukhoa%' 
                            or description like '%$tukhoa%'
                            or summary like '%$tukhoa%')
                        order by name";
                        }
                        $result = mysqli_query($conn, $sql_str);

                        ?>
                        <div class="col-lg-4 col-md-4">
                            <div class="filter__found">
                                <h6>Có <span><?= mysqli_num_rows($result) ?></span> sản phẩm</h6>
                            </div>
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
                                    <ul class="product__item__pic__hover">
                                        <li><a href="#"><i class="fa fa-heart"></i></a></li>
                                        <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <div class="product__item__text">
                                    <h6><a href="sanpham.php?id=<?= $row['id'] ?>"><?= $row['name'] ?></a></h6>
                                    <?= $row['price'] ?>
                                    <div class="prices">
                                        <span class="old"><?= $row['price'] ?></span> - 
                                        <span class="curr"><?= number_format($row['disscounted_price'], 0, '', '.') . " VNĐ" ?></span>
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

<?php

require_once('components/footer.php');
?>