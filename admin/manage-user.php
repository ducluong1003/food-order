<?php
require_once('partials/menu.php');
?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Quản lý người dùng</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Xem thông tin tài khoản và hoạt động đặt hàng / trao đổi của người dùng.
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

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">STT</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;text-align:left;">Họ tên</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Tên đăng nhập</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Email</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Số điện thoại</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Số đơn hàng</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Tổng chi tiêu</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Đơn gần nhất</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Ngày tạo</th>

                    </tr>
                </thead>


                <tbody>

                    <?php

                    $sql = "
SELECT 
u.id,
u.full_name,
u.username,
u.email,
u.phone,
u.status,
u.created_at,
COALESCE(o.total_orders,0) AS total_orders,
COALESCE(o.total_amount,0) AS total_amount,
o.last_order_date
FROM tbl_user u
LEFT JOIN (
SELECT 
user_id,
COUNT(*) AS total_orders,
SUM(total) AS total_amount,
MAX(order_date) AS last_order_date
FROM tbl_order
GROUP BY user_id
) AS o ON u.id = o.user_id
ORDER BY u.created_at DESC
";

                    $res = mysqli_query($conn, $sql);

                    if ($res) {

                        $sn = 1;

                        if (mysqli_num_rows($res) > 0) {

                            while ($row = mysqli_fetch_assoc($res)) {

                                ?>

                                <tr style="border-bottom:1px solid #f0f2f5;">

                                    <td style="padding:10px 8px;">
                                        <?php echo $sn++; ?>
                                    </td>

                                    <td style="padding:10px 8px;font-weight:600;">
                                        <?php echo htmlspecialchars($row['full_name']); ?>
                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo htmlspecialchars($row['username']); ?>
                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo htmlspecialchars($row['phone']); ?>
                                    </td>

                                    <td style="padding:10px 8px;text-align:center;">
                                        <?php echo (int) $row['total_orders']; ?>
                                    </td>

                                    <td style="padding:10px 8px;font-weight:600;color:#ff6b81;">
                                        <?php echo number_format($row['total_amount'], 0, ',', '.'); ?> đ
                                    </td>

                                    <td style="padding:10px 8px;">

                                        <?php
                                        if (!empty($row['last_order_date'])) {
                                            echo date('d/m/Y H:i', strtotime($row['last_order_date']));
                                        } else {
                                            echo "<span style='color:#57606f;'>Chưa có</span>";
                                        }
                                        ?>

                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?>
                                    </td>

                                </tr>

                                <?php
                            }
                        } else {
                            ?>

                            <tr>
                                <td colspan="9" style="color:red;text-align:center;padding:15px;">
                                    Chưa có người dùng nào
                                </td>
                            </tr>

                            <?php
                        }
                    } else {
                        ?>

                        <tr>
                            <td colspan="9" style="color:red;text-align:center;padding:15px;">
                                Lỗi tải dữ liệu: <?php echo htmlspecialchars(mysqli_error($conn)); ?>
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

<?php include('partials/footer.php'); ?>