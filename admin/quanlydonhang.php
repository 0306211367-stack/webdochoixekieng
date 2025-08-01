<?php
require_once("includes/auth_admin.php"); // bảo vệ trang chỉ cho admin
require('includes/header.php');

// Map trạng thái từ tiếng Anh => tiếng Việt
$status_map = [
    'Processing' => 'Đang xử lý',
    'Confirmed' => 'Đã xác nhận',
    'Shipping' => 'Đang giao hàng',
    'Delivered' => 'Đã giao hàng',
    'Cancelled' => 'Đã hủy'
];
?>

<style>
    .Processing,
    .Confirmed,
    .Shipping,
    .Delivered,
    .Cancelled {
        display: block;

    }

    .Processing {
        background-color: orange;
    }

    .Confirmed {
        background-color: yellowgreen;
    }

    .Shipping {
        background-color: lightblue;
    }

    .Delivered {
        background-color: green;
    }

    .Cancelled {
        background-color: red;
    }
</style>
<div>




    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Blog</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã đơn hàng</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require('../db/conn.php');
                        $sql_str = "select 
    * from orders
    order by created_at";
                        $result = mysqli_query($conn, $sql_str);
                        $stt = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $stt++;
                        ?>


                            <tr>
                                <td><?= $stt ?></td>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <span class='<?= $row['status'] ?>'>
                                        <?= $status_map[$row['status']] ?? $row['status'] ?>
                                    </span>
                                </td>


                                <td>
                                    <a class="btn btn-warning" href="chitietdonhang.php?id=<?= $row['id'] ?>">Xem</a>

                                </td>

                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<?php
require('includes/footer.php');
?>