<?php
session_start();
$errorMsg = "";
if (isset($_POST["btSubmit"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    require_once("db/conn.php");

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // So sánh mật khẩu đã mã hóa
        if (password_verify($password, $row["password"])) {
            $_SESSION['user'] = $row;

            // 🔐 Phân quyền đăng nhập
            if ($row['type'] === 'admin') {
                header("Location: admin/danhsachsanpham.php");
            } else {
                header("Location: trangchu.php");
            }
            exit;
        } else {
            $errorMsg = "Sai mật khẩu, vui lòng thử lại.";
        }
    } else {
        $errorMsg = "Tài khoản không tồn tại.";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Đăng nhập vào hệ thống quản trị cửa hàng xe kiểng">
    <meta name="author" content="Hoàng Lam">
    <link rel="icon" href="img/logo.png" type="image/png">
    <title>Đăng nhập - Xe Kiểng</title>

    <!-- Bootstrap 5.3.3 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome 6.6.0 CSS via CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css" integrity="sha384-NqEDvOr3m7M4VChK5VvN1WygC42JylR+DT+b9k2hFQS5mOKT3fdL4rctf4Yv0alB" crossorigin="anonymous">
    <!-- Google Fonts (Montserrat for modern look) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom styles for SB Admin 2 -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Custom styles for Xe Kiểng theme -->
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

        .card-body {
            padding: 2rem;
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

        .text-danger {
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        h4.text-center {
            color: #333;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 576px) {
            .card {
                margin: 1rem;
            }

            .form-control-user {
                padding: 1rem;
            }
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
                                    <h4 class="text-center mb-4">Đăng nhập hệ thống xe kiểng</h4>
                                    <?php if (isset($_POST["btSubmit"]) && $errorMsg) echo "<p class='text-danger'>$errorMsg</p>"; ?>
                                    <form class="user" method="post">
                                        <div class="mb-3">
                                            <input type="email" name="email" class="form-control form-control-user" id="exampleInputEmail" aria-describedby="emailHelp" placeholder="Nhập địa chỉ email" required>
                                        </div>
                                        <div class="mb-3">
                                            <input type="password" name="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Nhập mật khẩu" required>
                                        </div>
                                        <button name="btSubmit" class="btn btn-primary btn-user btn-block">
                                            Đăng nhập
                                        </button>
                                        <p class="text-center mt-3">Bạn chưa có tài khoản? <a href="./dangky.php">Đăng ký</a></p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Plugins via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>