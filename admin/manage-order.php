<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Quản lý đơn hàng</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Danh sách các đơn hàng của khách hàng.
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
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Mã đơn</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Món ăn</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Giá</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">SL</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Tổng</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Ngày đặt</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Trạng thái</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Khách hàng</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Liên hệ</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Email</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Địa chỉ</th>
                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">Thao tác</th>

                    </tr>
                </thead>

                <tbody>

                    <?php

                    $sql = "SELECT * FROM tbl_order ORDER BY id DESC";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    $sn = 1;

                    if ($count > 0) {

                        while ($row = mysqli_fetch_assoc($res)) {

                            $id = $row['id'];
                            $order_code = isset($row['order_code']) ? $row['order_code'] : 'N/A';
                            $food = $row['food'];
                            $price = $row['price'];
                            $qty = $row['qty'];
                            $total = $row['total'];
                            $order_date = $row['order_date'];
                            $status = $row['status'];
                            $customer_name = $row['customer_name'];
                            $customer_contact = $row['customer_contact'];
                            $customer_email = $row['customer_email'];
                            $customer_address = $row['customer_address'];

                            ?>

                            <tr style="border-bottom:1px solid #f0f2f5;">

                                <td style="padding:10px 8px;"><?php echo $sn++; ?></td>

                                <td style="padding:10px 8px;white-space:nowrap;">

                                    <strong style="color:#ff6b81;"><?php echo htmlspecialchars($order_code); ?></strong>

                                    <?php if ($order_code != 'N/A') { ?>

                                        <button onclick="copyOrderCode('<?php echo htmlspecialchars($order_code); ?>')" style="
margin-left:6px;
padding:4px 8px;
background:#ecf0f1;
border:none;
border-radius:4px;
cursor:pointer;
font-size:12px;
">

                                            📋

                                        </button>

                                    <?php } ?>

                                </td>

                                <td style="padding:10px 8px;font-weight:600;"><?php echo $food; ?></td>

                                <td style="padding:10px 8px;"><?php echo number_format($price, 0, ',', '.'); ?> đ</td>

                                <td style="padding:10px 8px;"><?php echo $qty; ?></td>

                                <td style="padding:10px 8px;font-weight:600;color:#ff6b81;">
                                    <?php echo number_format($total, 0, ',', '.'); ?> đ
                                </td>

                                <td style="padding:10px 8px;"><?php echo $order_date; ?></td>

                                <td style="padding:10px 8px;">

                                    <?php

                                    if ($status == "Ordered") {
                                        echo "<span>Đã đặt</span>";
                                    } elseif ($status == "On Delivery") {
                                        echo "<span style='color:orange;'>Đang giao</span>";
                                    } elseif ($status == "Delivered") {
                                        echo "<span style='color:green;'>Đã giao</span>";
                                    } elseif ($status == "Cancelled") {
                                        echo "<span style='color:red;'>Đã hủy</span>";
                                    }

                                    ?>

                                </td>

                                <td style="padding:10px 8px;"><?php echo $customer_name; ?></td>
                                <td style="padding:10px 8px;"><?php echo $customer_contact; ?></td>
                                <td style="padding:10px 8px;"><?php echo $customer_email; ?></td>
                                <td style="padding:10px 8px;"><?php echo $customer_address; ?></td>

                                <td style="padding:10px 8px;white-space:nowrap;">

                                    <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id ?>"
                                        style="
display:inline-block;padding:6px 12px;border-radius:999px;background:#ecf0f1;color:#2c3e50;font-size:12px;text-decoration:none;">

                                        Cập nhật

                                    </a>

                                </td>

                            </tr>

                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='13' style='color:red;text-align:center;'>Chưa có đơn hàng nào</td></tr>";
                    }
                    ?>

                </tbody>
            </table>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    function copyOrderCode(orderCode) {

        navigator.clipboard.writeText(orderCode).then(function () {

            Swal.fire({
                icon: 'success',
                title: 'Đã copy!',
                text: 'Mã đơn hàng: ' + orderCode,
                timer: 2000,
                showConfirmButton: false
            });

        });

    }

</script>

<?php include('partials/footer.php') ?>