<?php
include('../config/constants.php');
require_once('partials/login-check.php');
require_once('partials/menu.php');
?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Quản lý thanh toán</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Danh sách các giao dịch thanh toán trong hệ thống.
        </p>


        <div style="
background:#ffffff;
border-radius:12px;
padding:18px 20px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
overflow-x:auto;
">

            <table style="
width:100%;
border-collapse:separate;
border-spacing:0;
font-size:14px;
">

                <thead>
                    <tr style="background:#f8f9fb;">

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">ID</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Mã đơn</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Phương thức</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Số tiền</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Trạng thái</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Mã giao dịch</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Ngày tạo</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Ngày thanh toán</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Thao tác</th>

                    </tr>
                </thead>

                <tbody>

                    <?php

                    $payment_sql = "SELECT * FROM tbl_payment ORDER BY id DESC";
                    $payment_res = mysqli_query($conn, $payment_sql);

                    if (mysqli_num_rows($payment_res) > 0) {

                        while ($payment = mysqli_fetch_assoc($payment_res)) {

                            $status_class = '';
                            $status_text = '';

                            switch ($payment['payment_status']) {

                                case 'pending':
                                    $status_class = "style='color:orange;font-weight:600;'";
                                    $status_text = "Chờ thanh toán";
                                    break;

                                case 'success':
                                    $status_class = "style='color:green;font-weight:600;'";
                                    $status_text = "Thành công";
                                    break;

                                case 'failed':
                                    $status_class = "style='color:red;font-weight:600;'";
                                    $status_text = "Thất bại";
                                    break;

                                case 'cancelled':
                                    $status_class = "style='color:#57606f;font-weight:600;'";
                                    $status_text = "Đã hủy";
                                    break;

                                case 'refunded':
                                    $status_class = "style='color:purple;font-weight:600;'";
                                    $status_text = "Đã hoàn tiền";
                                    break;

                            }

                            ?>

                            <tr style="border-bottom:1px solid #f0f2f5;">

                                <td style="padding:10px 8px;">
                                    <?php echo $payment['id']; ?>
                                </td>

                                <td style="padding:10px 8px;">
                                    <strong style="color:#ff6b81;">
                                        <?php echo htmlspecialchars($payment['order_code']); ?>
                                    </strong>
                                </td>

                                <td style="padding:10px 8px;">
                                    <?php echo strtoupper($payment['payment_method']); ?>
                                </td>

                                <td style="padding:10px 8px;font-weight:600;color:#ff6b81;">
                                    <?php echo number_format($payment['amount'], 0, ',', '.'); ?> đ
                                </td>

                                <td style="padding:10px 8px;" <?php echo $status_class; ?>>
                                    <?php echo $status_text; ?>
                                </td>

                                <td style="padding:10px 8px;">
                                    <?php echo htmlspecialchars($payment['transaction_id'] ?? 'N/A'); ?>
                                </td>

                                <td style="padding:10px 8px;">
                                    <?php echo date('d/m/Y H:i', strtotime($payment['created_at'])); ?>
                                </td>

                                <td style="padding:10px 8px;">
                                    <?php echo $payment['paid_at'] ? date('d/m/Y H:i', strtotime($payment['paid_at'])) : 'N/A'; ?>
                                </td>

                                <td style="padding:10px 8px;white-space:nowrap;">

                                    <a href="<?php echo SITEURL; ?>admin/manage-order.php?search=<?php echo urlencode($payment['order_code']); ?>"
                                        style="
display:inline-block;
padding:6px 12px;
border-radius:999px;
background:#ecf0f1;
color:#2c3e50;
font-size:12px;
text-decoration:none;
margin-right:4px;
">

                                        Xem đơn

                                    </a>

                                    <?php if ($payment['payment_status'] == 'success') { ?>

                                        <a href="<?php echo SITEURL; ?>admin/refund.php?order_code=<?php echo urlencode($payment['order_code']); ?>"
                                            style="
display:inline-block;
padding:6px 12px;
border-radius:999px;
background:#ff6b81;
color:white;
font-size:12px;
text-decoration:none;
">

                                            Hoàn tiền

                                        </a>

                                    <?php } ?>

                                </td>

                            </tr>

                            <?php

                        }

                    } else {

                        echo "<tr><td colspan='9' style='color:red;text-align:center;'>Chưa có giao dịch thanh toán nào</td></tr>";

                    }

                    ?>

                </tbody>
            </table>

        </div>

    </div>
</div>

<?php include('partials/footer.php'); ?>