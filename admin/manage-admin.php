<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Quản lý quản trị viên</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Danh sách các tài khoản quản trị hệ thống.
        </p>


        <a href="add-admin.php" style="
display:inline-block;
margin-bottom:20px;
padding:8px 16px;
border-radius:999px;
background:#1e90ff;
color:white;
font-size:13px;
font-weight:500;
text-decoration:none;
">

            + Thêm quản trị viên

        </a>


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

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;text-align:left;">
                            Họ tên
                        </th>

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">
                            Email
                        </th>

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;">
                            Số điện thoại
                        </th>

                        <th style="padding:12px 10px;border-bottom:1px solid #e0e6ed;text-align:center;">
                            Thao tác
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $sql = "SELECT id, full_name, email, phone FROM tbl_admin ORDER BY id ASC";

                    $res = mysqli_query($conn, $sql);

                    if ($res instanceof mysqli_result) {

                        $sn = 1;

                        if (mysqli_num_rows($res) > 0) {

                            while ($rows = mysqli_fetch_assoc($res)) {

                                $id = $rows['id'];
                                $full_name = $rows['full_name'];
                                $email = $rows['email'];
                                $phone = $rows['phone'];

                                ?>

                                <tr style="border-bottom:1px solid #f0f2f5;">

                                    <td style="padding:10px 8px;">
                                        <?php echo $sn++; ?>
                                    </td>

                                    <td style="padding:10px 8px;font-weight:600;">
                                        <?php echo htmlspecialchars($full_name); ?>
                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo htmlspecialchars($email); ?>
                                    </td>

                                    <td style="padding:10px 8px;">
                                        <?php echo htmlspecialchars($phone); ?>
                                    </td>

                                    <td style="padding:10px 8px;text-align:center;white-space:nowrap;">

                                        <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" style="
display:inline-block;
padding:6px 12px;
border-radius:999px;
background:#ecf0f1;
color:#2c3e50;
font-size:12px;
text-decoration:none;
margin-right:4px;
">

                                            Cập nhật

                                        </a>


                                        <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" style="
display:inline-block;
padding:6px 12px;
border-radius:999px;
background:#ff6b81;
color:white;
font-size:12px;
text-decoration:none;
">

                                            Xóa

                                        </a>

                                    </td>

                                </tr>

                                <?php

                            }

                        } else {

                            ?>

                            <tr>

                                <td colspan="5" style="color:red;text-align:center;padding:15px;">
                                    Chưa có quản trị viên nào
                                </td>

                            </tr>

                            <?php

                        }

                    } else {

                        ?>

                        <tr>

                            <td colspan="5" style="color:red;text-align:center;padding:15px;">
                                Lỗi khi tải danh sách quản trị viên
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