<?php
require_once '../config/constants.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;
    $status = $_POST['status'];
    $customer_name = $_POST['customer_name'];
    $customer_contact = $_POST['customer_contact'];
    $customer_email = $_POST['customer_email'];
    $customer_address = $_POST['customer_address'];

    $sql2 = "UPDATE tbl_order SET
qty='$qty',
total='$total',
status='$status',
customer_name='$customer_name',
customer_contact='$customer_contact',
customer_email='$customer_email',
customer_address='$customer_address'
WHERE id='$id'";

    $res2 = mysqli_query($conn, $sql2);

    if ($res2 == TRUE) {
        $_SESSION['update'] = "Cập nhật đơn hàng thành công!";
        header('location:' . SITEURL . 'admin/manage-order.php');
        exit();
    } else {
        $_SESSION['update'] = "Cập nhật đơn hàng thất bại!";
        header('location:' . SITEURL . 'admin/manage-order.php');
        exit();
    }
}

require 'partials/menu.php'
    ?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Cập nhật đơn hàng</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Chỉnh sửa thông tin đơn hàng của khách.
        </p>

        <?php

        if (isset($_GET['id'])) {

            $id = $_GET['id'];

            $sql = "SELECT * FROM tbl_order WHERE id='$id'";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if ($count == 1) {

                $row = mysqli_fetch_assoc($res);

                $food = $row['food'];
                $price = $row['price'];
                $qty = $row['qty'];
                $status = $row['status'];
                $customer_name = $row['customer_name'];
                $customer_contact = $row['customer_contact'];
                $customer_email = $row['customer_email'];
                $customer_address = $row['customer_address'];

            } else {
                header('location:' . SITEURL . 'admin/manage-order.php');
                exit();
            }

        } else {
            header('location:' . SITEURL . 'admin/manage-order.php');
            exit();
        }

        ?>

        <div style="
background:#ffffff;
border-radius:12px;
padding:25px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
width:700px;
margin:auto;
">

            <form action="" method="post">

                <table style="width:100%;border-spacing:0 14px;font-size:14px;">

                    <tr>
                        <td style="width:180px;font-weight:bold;">Tên món ăn</td>
                        <td><b><?php echo $food; ?></b></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Giá</td>
                        <td><b><?php echo number_format($price, 0, ',', '.'); ?> đ</b></td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Số lượng</td>
                        <td>
                            <input type="number" name="qty" value="<?php echo $qty; ?>"
                                style="width:120px;padding:6px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Trạng thái</td>

                        <td>

                            <select name="status" style="padding:6px;border:1px solid #ccc;border-radius:5px;">

                                <option value="Ordered">Đã đặt hàng</option>
                                <option value="On Delivery">Đang giao hàng</option>
                                <option value="Delivered">Đã giao hàng</option>
                                <option value="Cancelled">Đã hủy</option>

                            </select>

                            <br><br>

                            <?php

                            if ($status == "Ordered") {
                                echo "<span>Đã đặt hàng</span>";
                            }

                            if ($status == "On Delivery") {
                                echo "<span style='color:orange;font-weight:600;'>Đang giao hàng</span>";
                            }

                            if ($status == "Delivered") {
                                echo "<span style='color:green;font-weight:600;'>Đã giao hàng</span>";
                            }

                            if ($status == "Cancelled") {
                                echo "<span style='color:red;font-weight:600;'>Đã hủy</span>";
                            }

                            ?>

                        </td>

                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Tên khách hàng</td>
                        <td>
                            <input type="text" name="customer_name" value="<?php echo $customer_name; ?>"
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Liên hệ</td>
                        <td>
                            <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>"
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Email</td>
                        <td>
                            <input type="text" name="customer_email" value="<?php echo $customer_email; ?>"
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;">
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:bold;">Địa chỉ</td>
                        <td>
                            <textarea name="customer_address" rows="5"
                                style="width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;"><?php echo $customer_address; ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="text-align:center;padding-top:10px;">

                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="price" value="<?php echo $price; ?>">

                            <input type="submit" name="submit" value="Cập nhật đơn hàng" style="
background:#2ed573;
color:white;
padding:10px 22px;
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

    </div>
</div>

<?php require 'partials/footer.php' ?>