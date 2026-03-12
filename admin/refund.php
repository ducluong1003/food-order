<?php
include('../config/constants.php');
require_once('partials/login-check.php');
require_once('partials/menu.php');

/* =============================
   XỬ LÝ TẠO YÊU CẦU HOÀN TIỀN
============================= */

if (isset($_POST['process_refund'])) {

    $order_code = $_POST['order_code'] ?? '';
    $refund_amount = floatval($_POST['refund_amount'] ?? 0);
    $refund_reason = mysqli_real_escape_string($conn, $_POST['refund_reason'] ?? '');
    $refund_method = $_POST['refund_method'] ?? 'original';

    if (empty($order_code) || $refund_amount <= 0 || empty($refund_reason)) {
        $_SESSION['refund-error'] = "Vui lòng điền đầy đủ thông tin!";
        header('location:' . SITEURL . 'admin/refund.php');
        exit();
    }


    /* =============================
       KIỂM TRA PAYMENT
    ============================= */

    $payment_sql = "SELECT * FROM tbl_payment 
WHERE order_code=? AND payment_status='success'
ORDER BY id DESC LIMIT 1";

    $stmt = mysqli_prepare($conn, $payment_sql);

    mysqli_stmt_bind_param($stmt, "s", $order_code);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $payment = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$payment) {
        $_SESSION['refund-error'] = "Không tìm thấy giao dịch thanh toán!";
        header('location:' . SITEURL . 'admin/refund.php');
        exit();
    }

    $payment_id = $payment['id'];
    $user_id = $payment['user_id'];


    /* =============================
       KIỂM TRA ĐÃ HOÀN TIỀN CHƯA
    ============================= */

    $check_sql = "SELECT * FROM tbl_refund
WHERE payment_id=? AND refund_status IN('pending','processing','completed')";

    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, "i", $payment_id);
    mysqli_stmt_execute($stmt);

    $check_result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check_result) > 0) {
        mysqli_stmt_close($stmt);

        $_SESSION['refund-error'] = "Đơn hàng đã được hoàn tiền!";
        header('location:' . SITEURL . 'admin/refund.php');
        exit();
    }

    mysqli_stmt_close($stmt);


    /* =============================
       TẠO REFUND
    ============================= */

    $refund_sql = "INSERT INTO tbl_refund
(order_code,payment_id,user_id,refund_amount,refund_reason,refund_status,refund_method,processed_by)
VALUES(?,?,?,?,?,'pending',?,?)";

    $stmt = mysqli_prepare($conn, $refund_sql);

    $admin_id = $_SESSION['admin_id'] ?? null;

    mysqli_stmt_bind_param(
        $stmt,
        "siidssi",
        $order_code,
        $payment_id,
        $user_id,
        $refund_amount,
        $refund_reason,
        $refund_method,
        $admin_id
    );

    if (mysqli_stmt_execute($stmt)) {

        $refund_id = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);


        /* UPDATE PAYMENT */

        $update_payment = "UPDATE tbl_payment
SET payment_status='refunded'
WHERE id=?";

        $stmt = mysqli_prepare($conn, $update_payment);
        mysqli_stmt_bind_param($stmt, "i", $payment_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);


        /* UPDATE ORDER */

        $update_order = "UPDATE tbl_order
SET payment_status='refunded',status='Cancelled'
WHERE order_code=?";

        $stmt = mysqli_prepare($conn, $update_order);
        mysqli_stmt_bind_param($stmt, "s", $order_code);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);


        $_SESSION['refund-success'] = "Đã tạo yêu cầu hoàn tiền thành công! ID: " . $refund_id;

    } else {

        $_SESSION['refund-error'] = "Có lỗi khi tạo yêu cầu hoàn tiền.";

    }

    header('location:' . SITEURL . 'admin/refund.php');
    exit();

}



/* =============================
   CẬP NHẬT TRẠNG THÁI REFUND
============================= */

if (isset($_POST['update_refund_status'])) {

    $refund_id = intval($_POST['refund_id']);
    $refund_status = $_POST['refund_status'];
    $transaction_id = mysqli_real_escape_string($conn, $_POST['refund_transaction_id']);

    $sql = "UPDATE tbl_refund
SET refund_status=?,
refund_transaction_id=?,
processed_by=?,
processed_at=" . ($refund_status == "completed" ? "NOW()" : "NULL") . ",
updated_at=NOW()
WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    $admin_id = $_SESSION['admin_id'] ?? null;

    mysqli_stmt_bind_param(
        $stmt,
        "ssii",
        $refund_status,
        $transaction_id,
        $admin_id,
        $refund_id
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['refund-success'] = "Cập nhật trạng thái hoàn tiền thành công!";

    header('location:' . SITEURL . 'admin/refund.php');
    exit();
}
?>



<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Quản lý hoàn tiền</h1>

        <?php
        if (isset($_SESSION['refund-success'])) {
            echo "<div class='success'>" . $_SESSION['refund-success'] . "</div>";
            unset($_SESSION['refund-success']);
        }

        if (isset($_SESSION['refund-error'])) {
            echo "<div class='error'>" . $_SESSION['refund-error'] . "</div>";
            unset($_SESSION['refund-error']);
        }
        ?>

        <br><br>


        <!-- =============================
     FORM HOÀN TIỀN
============================= -->

        <div style="
background:#fff;
padding:25px;
border-radius:10px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
margin-bottom:30px;
">

            <h2>Tạo yêu cầu hoàn tiền</h2>

            <form method="POST">

                <table style="width:100%;border-spacing:0 12px;">

                    <tr>
                        <td style="width:180px;font-weight:bold;">Mã đơn hàng</td>
                        <td>
                            <input type="text" name="order_code" required
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Số tiền hoàn</td>
                        <td>
                            <input type="number" name="refund_amount" required
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Lý do</td>
                        <td>
                            <textarea name="refund_reason" rows="4" required
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;"></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Phương thức</td>
                        <td>

                            <select name="refund_method"
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">

                                <option value="original">Hoàn về phương thức gốc</option>
                                <option value="bank_transfer">Chuyển khoản</option>
                                <option value="cash">Tiền mặt</option>

                            </select>

                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="text-align:center;padding-top:10px;">

                            <input type="submit" name="process_refund" value="Tạo yêu cầu hoàn tiền" style="
background:#ff6b81;
color:white;
padding:10px 20px;
border:none;
border-radius:999px;
font-weight:bold;
cursor:pointer;
">

                        </td>
                    </tr>

                </table>

            </form>

        </div>



        <!-- =============================
     DANH SÁCH REFUND
============================= -->

        <div style="
background:#ffffff;
border-radius:12px;
padding:18px 20px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
overflow-x:auto;
">

            <h2>Danh sách yêu cầu hoàn tiền</h2>
            <br>

            <table style="
width:100%;
border-collapse:separate;
border-spacing:0;
font-size:14px;
">

                <thead>

                    <tr style="background:#f8f9fb;">

                        <th style="padding:12px;">ID</th>
                        <th style="padding:12px;">Mã đơn</th>
                        <th style="padding:12px;">Số tiền</th>
                        <th style="padding:12px;">Lý do</th>
                        <th style="padding:12px;">Trạng thái</th>
                        <th style="padding:12px;">Phương thức</th>
                        <th style="padding:12px;">Ngày tạo</th>
                        <th style="padding:12px;">Người xử lý</th>
                        <th style="padding:12px;">Thao tác</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $sql = "SELECT r.*,a.full_name admin_name
FROM tbl_refund r
LEFT JOIN tbl_admin a ON r.processed_by=a.id
ORDER BY r.id DESC";

                    $res = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($res) > 0) {

                        while ($refund = mysqli_fetch_assoc($res)) {

                            ?>

                            <tr style="border-bottom:1px solid #f0f2f5;">

                                <td style="padding:10px;"><?php echo $refund['id']; ?></td>

                                <td style="padding:10px;font-weight:600;color:#ff6b81;">
                                    <?php echo htmlspecialchars($refund['order_code']); ?>
                                </td>

                                <td style="padding:10px;font-weight:600;">
                                    <?php echo number_format($refund['refund_amount'], 0, ',', '.'); ?> đ
                                </td>

                                <td style="padding:10px;">
                                    <?php echo htmlspecialchars($refund['refund_reason']); ?>
                                </td>

                                <td style="padding:10px;">
                                    <?php echo $refund['refund_status']; ?>
                                </td>

                                <td style="padding:10px;">
                                    <?php echo $refund['refund_method']; ?>
                                </td>

                                <td style="padding:10px;">
                                    <?php echo date('d/m/Y H:i', strtotime($refund['created_at'])); ?>
                                </td>

                                <td style="padding:10px;">
                                    <?php echo $refund['admin_name'] ?? 'Chờ xử lý'; ?>
                                </td>

                                <td style="padding:10px;">

                                    <button
                                        onclick="openRefundModal(<?php echo $refund['id']; ?>,'<?php echo $refund['order_code']; ?>','<?php echo $refund['refund_status']; ?>')"
                                        style="
padding:6px 12px;
border-radius:999px;
background:#ecf0f1;
border:none;
cursor:pointer;
font-size:12px;
">

                                        Cập nhật

                                    </button>

                                </td>

                            </tr>

                            <?php
                        }

                    } else {

                        echo "<tr><td colspan='9' style='color:red;text-align:center;'>Chưa có yêu cầu hoàn tiền</td></tr>";

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>
</div>

<?php include('partials/footer.php'); ?>