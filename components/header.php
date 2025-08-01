<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="img/logo.png" type="image/png">
    <title>Shop Xe Kiểng Hoàng Lam | Nơi gắn kết đam mê</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">
    <!-- Font Awesome CDN mới nhất (v6.x) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
        <div class="humberger__menu__logo">
            <a href="trangchu.php"><img src="img/logo.png" alt=""></a>
        </div>
        <div class="humberger__menu__cart">
            <ul>
                <!-- Sản phẩm yêu thích -->
                <li>
                    <a href="./sanphamyeuthich.php">
                        <i class="fa fa-heart"></i> <span class="favorites-count">0</span>
                    </a>
                </li>

                <!-- Giỏ hàng -->
                <li>
                    <a href="./giohang.php"><i class="fa fa-shopping-bag"></i>
                        <span>
                            <?php
                            $cart = [];
                            if (isset($_SESSION['cart'])) {
                                $cart = $_SESSION['cart'];
                            }
                            $count = 0;  // Hiển thị số lượng sản phẩm trong giỏ hàng
                            $tongtien = 0;
                            foreach ($cart as $item) {
                                $count += $item['qty'];
                                $tongtien += $item['qty'] * $item['disscounted_price'];
                            }
                            // Hiển thị số lượng
                            echo $count;
                            ?>
                        </span>
                    </a>
                </li>
            </ul>
            <div class="header__cart__price">Tổng tiền: <span><?= number_format($tongtien, 0, '', '.') . " VNĐ" ?></span></div>

        </div>
        <div class="humberger__menu__widget">
            <div class="header__top__right__auth">
                <a href="./dangnhap.php"><i class="fa fa-user"></i> Đăng nhập</a>
            </div>
        </div>
        <nav class="humberger__menu__nav mobile-menu">
            <ul>
                <li class="active"><a href="./trangchu.php">Trang chủ</a></li>
                <li><a href="./cuahang.php">Cửa hàng</a></li>
                <li><a href="./lienhe.php">Liên hệ</a></li>
            </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="header__top__right__social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
            <a href="#"><i class="fa fa-pinterest-p"></i></a>
        </div>
        <div class="humberger__menu__contact">
            <ul>
                <li><i class="fa fa-envelope"></i> shopxekieng@gmail.com</li>
                <li>Shop Xe Kiểng Hoàng Lam</li>
            </ul>
        </div>
    </div>

    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__left">
                            <ul>
                                <li><i class="fa fa-envelope"></i> shopxekieng@gmail.com</li>
                                <li>Shop Xe Kiểng Hoàng Lam</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__right">
                            <div class="header__top__right__social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                                <a href="#"><i class="fa fa-pinterest-p"></i></a>
                            </div>
                            <div class="header__top__right__auth">
                                <?php if (isset($_SESSION['user'])): ?>
                                    <div class="dropdown d-inline-block">
                                        <a href="#" class="dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa fa-user"></i> Xin chào, <?= htmlspecialchars($_SESSION['user']['name']) ?>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Đăng xuất</a>
                                            </li>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <a href="dangnhap.php"><i class="fa fa-user"></i> Đăng nhập</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="header__logo w-50">
                        <a href="./trangchu.php"><img src="img/logo.png" alt=""></a>
                    </div>
                </div>
                <!-- Tìm kiếm sản phẩm -->
                <div class="col-lg-6 mt-3 mb-2">
                    <div class="hero__search__form">
                        <form action="timkiem.php" method="get">
                            <?php
                            require('./db/conn.php');
                            ?>
                            <input type="text" name="tukhoa" placeholder="Bạn cần tìm gì?">
                            <button type="submit" class="site-btn">Tìm</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-3 d-none d-lg-block">
                    <div class="header__cart">
                        <ul>
                            <!-- Sản phẩm yêu thích -->
                            <li>
                                <a href="./sanphamyeuthich.php">
                                    <i class="fa fa-heart"></i><span class="favorites-count">0</span>
                                </a>
                            </li>

                            <!-- Giỏ hàng -->
                            <li>
                                <a href="./giohang.php"><i class="fa fa-shopping-bag"></i>
                                    <span>
                                        <?php
                                        $cart = [];
                                        if (isset($_SESSION['cart'])) {
                                            $cart = $_SESSION['cart'];
                                        }
                                        $count = 0;  // Hiển thị số lượng sản phẩm trong giỏ hàng
                                        $tongtien = 0;
                                        foreach ($cart as $item) {
                                            $count += $item['qty'];
                                            $tongtien += $item['qty'] * $item['disscounted_price'];
                                        }
                                        // Hiển thị số lượng
                                        echo $count;
                                        ?>
                                    </span>
                                </a>
                            </li>
                        </ul>
                        <div class="header__cart__price">Tổng tiền: <span><?= number_format($tongtien, 0, '', '.') . " VNĐ" ?></span></div>
                    </div>
                </div>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>

    <?php
    if ($is_homepage) {
        echo '<section class="hero">';
    } else {
        echo '<section class="hero hero-normal">';
    }
    ?>

    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="hero__categories">
                    <div class="hero__categories__all">
                        <i class="fa fa-bars"></i>
                        <span>Danh mục sản phẩm</span>
                    </div>
                    <ul>
                        <?php

                        $sql_str = "select * from categories order by name";
                        $result = mysqli_query($conn, $sql_str);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <li><a href="#"><?= $row['name'] ?></a></li>

                        <?php } ?>

                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <nav class="header__menu">
                    <ul>
                        <li class="active"><a href="trangchu.php">Trang chủ</a></li>
                        <li><a href="cuahang.php">Cửa hàng</a></li>
                        <li><a href="./lienhe.php">Liên hệ</a></li>
                    </ul>
                </nav>

                <?php
                if ($is_homepage) {
                ?>
                    <div class="hero__item set-bg" data-setbg="img/hero/banner.jpg">
                        <div class="hero__text">
                            <span>Shop Xe Kiểng Hoàng Lam</span>
                            <h2>Độ Xe Chất <br />Phong Cách Riêng</h2>
                            <p>Giao hàng toàn quốc - Bảo hành uy tín</p>
                            <a href="cuahang.php" class="primary-btn">MUA NGAY</a>
                        </div>

                    </div>
                <?php
                }
                ?>

            </div>
        </div>
    </div>

    <script>
        function updateFavoritesCount() {
            const favorites = JSON.parse(localStorage.getItem("favorites")) || [];
            const countElements = document.querySelectorAll(".favorites-count");
            countElements.forEach(el => {
                el.textContent = favorites.length;
            });
        }


        document.addEventListener("DOMContentLoaded", function() {
            updateFavoritesCount();

            // Gán sự kiện cho tất cả nút yêu thích
            const favoriteButtons = document.querySelectorAll(".favorite-btn");

            favoriteButtons.forEach(btn => {
                const productId = btn.dataset.id;
                const productName = btn.dataset.name;
                const productImage = btn.dataset.img;

                btn.addEventListener("click", function() {
                    let favorites = JSON.parse(localStorage.getItem("favorites")) || [];

                    const existsIndex = favorites.findIndex(item => item.id === productId);
                    if (existsIndex === -1) {
                        // Chưa có thì thêm vào
                        favorites.push({
                            id: productId,
                            name: productName,
                            img: productImage
                        });
                        btn.classList.add("active");
                    } else {
                        // Nếu đã có thì xóa đi
                        favorites.splice(existsIndex, 1);
                        btn.classList.remove("active");
                    }

                    // Lưu lại
                    localStorage.setItem("favorites", JSON.stringify(favorites));
                    updateFavoritesCount(); // Cập nhật số lượng ngay
                });
            });
        });
    </script>

    <!-- Modal đăng xuát -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận đăng xuất</h5>
                    <button type="button" class="btn btn-sm btn-light rounded-circle" data-bs-dismiss="modal" aria-label="Đóng">
                        <i class="fas fa-times"></i>
                    </button>

                </div>
                <div class="modal-body">
                    Bạn có chắc chắn muốn đăng xuất?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <a href="dangxuat.php" class="btn btn-danger">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>