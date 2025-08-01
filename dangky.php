<?php
session_start();
$successMsg = "";
$errorMsg = "";

if (isset($_POST["btSubmit"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $status = 1;
    $type = 2;

    require_once("db/conn.php");

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $errorMsg = "Email đã tồn tại, vui lòng chọn email khác.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, status, type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $name, $email, $password, $phone, $address, $status, $type);
        if ($stmt->execute()) {
            $successMsg = "Đăng ký tài khoản thành công! Bạn có thể đăng nhập ngay.";
        } else {
            $errorMsg = "Có lỗi xảy ra: " . $stmt->error;
        }
        $stmt->close();
    }
    $check->close();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký tài khoản - Xe Kiểng</title>
    <link rel="icon" href="img/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/motorcycle-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Montserrat', sans-serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .form-control-user {
            border-radius: 20px;
            padding: 1.5rem 1rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease;
        }

        .form-control-user:focus {
            border-color: #dc3545;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
        }

        .btn-primary {
            background-color: #dc3545;
            border-color: #dc3545;
            border-radius: 20px;
            padding: 0.75rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #c82333;
            border-color: #c82333;
        }

        .text-danger,
        .text-success {
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-8 offset-lg-2">
                                <div class="p-5 text-center">
                                    <img src="img/logo.png" alt="Xe Kiểng Logo" class="logo">
                                    <h4 class="text-center mb-4">Đăng ký tài khoản</h4>
                                    <?php
                                    if ($errorMsg) echo "<p class='text-danger'>$errorMsg</p>";
                                    elseif ($successMsg) echo "<p class='text-success'>$successMsg</p>";
                                    ?>
                                    <form method="post">
                                        <div class="mb-3">
                                            <input type="text" name="name" class="form-control form-control-user" placeholder="Họ và tên" required>
                                        </div>
                                        <div class="mb-3">
                                            <input type="email" name="email" class="form-control form-control-user" placeholder="Địa chỉ email" required>
                                        </div>
                                        <div class="mb-3">
                                            <input type="password" name="password" class="form-control form-control-user" placeholder="Mật khẩu" required minlength="6">
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" name="phone" class="form-control form-control-user" placeholder="Số điện thoại">
                                        </div>
                                        <div class="mb-3">
                                            <textarea name="address" class="form-control form-control-user" rows="2" placeholder="Địa chỉ"></textarea>
                                        </div>
                                        <button type="submit" name="btSubmit" class="btn btn-primary w-100">Đăng ký</button>
                                        <p class="text-center mt-3">Đã có tài khoản? <a href="./dangnhap.php">Đăng nhập</a></p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>