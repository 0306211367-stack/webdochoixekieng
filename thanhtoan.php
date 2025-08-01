<?php
session_start();
$is_homepage = false;

$cart = [];
if (isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
}

require_once('./db/conn.php');

if (isset($_POST['btDathang'])) {
    // Kiểm tra giỏ hàng trống
    if (empty($cart)) {
        echo "<script>alert('Giỏ hàng trống! Vui lòng thêm sản phẩm trước khi thanh toán.');</script>";
        exit;
    }

    // Kiểm tra và gán giá trị từ $_POST
    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cod';

    // Lưu dữ liệu form vào session để sử dụng trong modal
    $_SESSION['checkout_data'] = [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'payment_method' => $payment_method
    ];

    // Kiểm tra các trường bắt buộc
    if (empty($firstname) || empty($lastname) || empty($phone) || empty($email) || empty($address)) {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin bắt buộc!');</script>";
        error_log("Missing required fields: " . print_r($_POST, true));
        exit;
    }

    // Ghi log để debug
    error_log("POST data: " . print_r($_POST, true));

    // Chỉ tạo đơn hàng mới nếu chưa có order_id trong session
    if (!isset($_SESSION['order_id'])) {
        // Sử dụng prepared statement để lưu đơn hàng
        $stmt = $conn->prepare("INSERT INTO orders (user_id, status, firstname, lastname, address, phone, email, created_at, updated_at, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, now(), now(), ?)");
        $user_id = 0; // Giá trị mặc định cho user_id
        $status = 'Processing';
        $stmt->bind_param("isssssss", $user_id, $status, $firstname, $lastname, $address, $phone, $email, $payment_method);

        if ($stmt->execute()) {
            $last_order_id = $conn->insert_id;
            $_SESSION['order_id'] = $last_order_id; // Lưu order_id vào session

            // Lưu chi tiết đơn hàng
            foreach ($cart as $item) {
                $masp = $item['id'];
                $disscounted_price = $item['disscounted_price'] ?? $item['price'];
                $qty = $item['qty'];
                $total = $qty * $disscounted_price;

                $stmt2 = $conn->prepare("INSERT INTO order_details (order_id, product_id, price, qty, total, created_at, updated_at) VALUES (?, ?, ?, ?, ?, now(), now())");
                $stmt2->bind_param("iiddi", $last_order_id, $masp, $disscounted_price, $qty, $total);
                $stmt2->execute();
                $stmt2->close();
            }

            $stmt->close();
        } else {
            error_log("SQL error: " . $conn->error);
            die("❌ SQL lỗi khi tạo đơn hàng: " . $conn->error);
        }
    }

    // Xử lý theo phương thức thanh toán
    if ($payment_method === 'cod') {
        unset($_SESSION["cart"]);
        unset($_SESSION['checkout_data']);
        unset($_SESSION['order_id']); // Xóa order_id sau khi hoàn tất
        header("Location: camon.php");
        exit;
    } elseif ($payment_method === 'bank') {
        if (isset($_POST['confirm']) && $_POST['confirm'] === '1') {
            unset($_SESSION["cart"]);
            unset($_SESSION['checkout_data']);
            unset($_SESSION['order_id']); // Xóa order_id sau khi hoàn tất
            header("Location: camon.php");
            exit;
        }
        // Nếu là bank nhưng chưa có confirm, hiển thị modal QR
    }
}

require_once('components/header.php');
?>

<style>
    .payment-option {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .payment-option input[type="radio"] {
        width: 14px;
        height: 14px;
        accent-color: #000;
        margin: 0;
    }
</style>

<section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Thanh toán</h2>
                    <div class="breadcrumb__option">
                        <a href="./trangchu.php">Trang chủ</a>
                        <span>Thanh toán</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="checkout spad">
    <div class="container">
        <div class="checkout__form">
            <h4>Thông tin Khách hàng</h4>
            <form action="thanhtoan.php" method="post" id="checkoutForm">
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Họ & tên lót<span>*</span></p>
                                    <input type="text" name="firstname" value="<?= isset($_SESSION['checkout_data']['firstname']) ? htmlspecialchars($_SESSION['checkout_data']['firstname']) : '' ?>" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Tên<span>*</span></p>
                                    <input type="text" name="lastname" value="<?= isset($_SESSION['checkout_data']['lastname']) ? htmlspecialchars($_SESSION['checkout_data']['lastname']) : '' ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="checkout__input">
                            <p>Địa chỉ nhận hàng:<span>*</span></p>
                            <input type="text" placeholder="Địa chỉ" class="checkout__input__add" name="address" value="<?= isset($_SESSION['checkout_data']['address']) ? htmlspecialchars($_SESSION['checkout_data']['address']) : '' ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Số điện thoại:<span>*</span></p>
                                    <input type="text" name="phone" value="<?= isset($_SESSION['checkout_data']['phone']) ? htmlspecialchars($_SESSION['checkout_data']['phone']) : '' ?>" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email:<span>*</span></p>
                                    <input type="email" name="email" value="<?= isset($_SESSION['checkout_data']['email']) ? htmlspecialchars($_SESSION['checkout_data']['email']) : '' ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h4>Đơn hàng</h4>
                            <div class="checkout__order__products">Sản phẩm <span>Thành tiền</span></div>
                            <ul>
                                <?php
                                $total = 0;
                                foreach ($cart as $item):
                                    $price = ($item['disscounted_price'] && $item['disscounted_price'] > 0) ? $item['disscounted_price'] : $item['price'];
                                    $subtotal = $item['qty'] * $price;
                                    $total += $subtotal;
                                ?>
                                    <li>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="checkout__order__total">
                                Tổng tiền: <span><?= number_format($total, 0, '', '.') ?> VNĐ</span>
                            </div>

                            <div class="checkout__input">
                                <p>Phương thức thanh toán:<span>*</span></p>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" <?= (isset($_SESSION['checkout_data']['payment_method']) && $_SESSION['checkout_data']['payment_method'] === 'cod') ? 'checked' : '' ?> checked>
                                    Thanh toán khi nhận hàng
                                </label><br>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="bank" <?= (isset($_SESSION['checkout_data']['payment_method']) && $_SESSION['checkout_data']['payment_method'] === 'bank') ? 'checked' : '' ?>>
                                    Chuyển khoản qua ngân hàng
                                </label>
                            </div>

                            <button type="submit" name="btDathang" class="site-btn">Đặt hàng</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Modal chuyển khoản -->
<div class="modal" id="qrModal" style="display:<?= (isset($_SESSION['checkout_data']['payment_method']) && $_SESSION['checkout_data']['payment_method'] === 'bank' && !isset($_POST['confirm'])) ? 'block' : 'none' ?>; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.6);">
    <div style="background:#fff; max-width:500px; margin:100px auto; padding:30px; position:relative; border-radius:10px; text-align:center;">
        <h4>Vui lòng quét mã QR để chuyển khoản</h4>
        <img src="./img/qr_code.jpg" alt="QR code" style="width:300px; margin:20px 0;">
        <p>Ngân hàng: MB Bank<br>Chủ tài khoản: NGUYEN PHAM HOANG LAM<br>Số tài khoản: 0368821733</p>
        <form action="thanhtoan.php" method="post" id="confirmForm">
            <?php
            // Sử dụng dữ liệu từ session để điền hidden inputs
            $fields = ['firstname', 'lastname', 'phone', 'email', 'address', 'payment_method'];
            foreach ($fields as $key) {
                if (isset($_SESSION['checkout_data'][$key])) {
                    echo "<input type='hidden' name='$key' value='" . htmlspecialchars($_SESSION['checkout_data'][$key]) . "'>";
                }
            }
            ?>
            <input type="hidden" name="btDathang" value="1">
            <input type="hidden" name="confirm" value="1">
            <button type="submit" class="site-btn">Tôi đã chuyển khoản</button>
        </form>
    </div>
</div>

<script>
    function showModal() {
        document.getElementById('qrModal').style.display = 'block';
    }

    function hideModal() {
        document.getElementById('qrModal').style.display = 'none';
    }

    window.onload = function() {
        const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
        const bankRadio = document.querySelector('input[name="payment_method"][value="bank"]');
        const form = document.getElementById('checkoutForm');

        form.onsubmit = function(e) {
            if (bankRadio.checked) {
                console.log("Bank selected - submitting form to save order and show modal");
                return true; // Cho phép form gửi để lưu đơn hàng và hiển thị modal
            }
            console.log("COD selected - submitting form");
            return true;
        };
    };
</script>

<?php require_once('components/footer.php'); ?>