<?php
session_start();
$is_homepage = false;

require_once('./db/conn.php');
require_once('components/header.php');
?>

<section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Sản phẩm yêu thích</h2>
                    <div class="breadcrumb__option">
                        <a href="./trangchu.php">Trang chủ</a>
                        <span>Yêu thích</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            <h4>Danh sách sản phẩm yêu thích</h4>
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="checkout__order">
                        <h4>Sản phẩm</h4>
                        <div class="checkout__order__products">
                            Danh sách <span>Thao tác</span>
                        </div>
                        <table class="table" id="favoritesTable">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Hình ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Nội dung sẽ được render bằng JS -->
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between mt-3">
                            <a href="cuahang.php" class="btn btn-primary">Tiếp tục mua sắm</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Yêu thích Section End -->
<script>
    function getFavorites() {
        return JSON.parse(localStorage.getItem("favorites")) || [];
    }

    function updateFavoritesCount() {
        const countElements = document.querySelectorAll(".favorites-count");
        const count = getFavorites().length;

        countElements.forEach(el => {
            el.textContent = count;
        });
    }


    function renderFavorites() {
        const favorites = getFavorites();
        const tableBody = document.querySelector("#favoritesTable tbody");
        tableBody.innerHTML = ""; // Xóa dữ liệu cũ

        if (favorites.length === 0) {
            tableBody.innerHTML = `
                <tr><td colspan="4" class="text-center">Chưa có sản phẩm yêu thích nào.</td></tr>
            `;
            return;
        }

        favorites.forEach((item, index) => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${index + 1}</td>
                <td><img src="${item.img}" alt="${item.name}" style="width: 80px; height: auto;"></td>
                <td>${item.name}</td>
                <td><button class="btn btn-danger btn-sm" data-id="${item.id}">Xóa</button></td>
            `;
            tableBody.appendChild(row);
        });

        // Gắn sự kiện "Xóa" sau khi render
        document.querySelectorAll('.btn-danger').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute("data-id");
                removeFavorite(id);
            });
        });
    }

    function removeFavorite(id) {
        let favorites = getFavorites();
        favorites = favorites.filter(item => item.id !== id);
        localStorage.setItem("favorites", JSON.stringify(favorites));
        renderFavorites(); // Cập nhật lại bảng
        updateFavoritesCount(); // Cập nhật số lượng ở icon
    }

    document.addEventListener("DOMContentLoaded", function() {
        renderFavorites();
        updateFavoritesCount();
    });
</script>


<?php
require_once('components/footer.php');
?>