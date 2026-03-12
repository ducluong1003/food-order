<?php require 'partials/menu.php'; ?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Cập nhật danh mục</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Chỉnh sửa thông tin danh mục món ăn.
        </p>

        <?php
        if (isset($_GET['id'])) {

            $id = $_GET['id'];

            $sql = "SELECT * FROM tbl_category WHERE id='$id'";
            $res = mysqli_query($conn, $sql);

            $count = mysqli_num_rows($res);

            if ($count == 1) {

                $row = mysqli_fetch_assoc($res);

                $title = $row['title'];
                $current_image = $row['image_name'];
                $featured = $row['featured'];
                $active = $row['active'];

            } else {

                $_SESSION['no-category-found'] = "<div class='error'>Không tìm thấy danh mục</div>";

                header('location: ' . SITEURL . 'admin/manage-category.php');

            }

        } else {

            header('location: ' . SITEURL . 'admin/manage-category.php');

        }
        ?>


        <div style="
background:#ffffff;
border-radius:12px;
padding:25px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
max-width:650px;
">

            <form action="" method="post" enctype="multipart/form-data">

                <table style="width:100%;border-collapse:separate;border-spacing:0 14px;font-size:14px;">

                    <tr>
                        <td style="width:180px;font-weight:600;">Tên danh mục</td>

                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>"
                                style="width:100%;padding:8px;border:1px solid #dfe4ea;border-radius:6px;">
                        </td>

                    </tr>


                    <tr>

                        <td style="font-weight:600;">Hình ảnh hiện tại</td>

                        <td>

                            <?php

                            if ($current_image != "") {

                                ?>

                                <img src="<?php echo SITEURL; ?>image/category/<?php echo $current_image; ?>" width="100"
                                    style="border-radius:8px;">

                                <?php

                            } else {

                                echo "<span style='color:red;font-size:12px;'>Chưa có hình ảnh</span>";

                            }

                            ?>

                        </td>

                    </tr>


                    <tr>

                        <td style="font-weight:600;">Hình ảnh mới</td>

                        <td>

                            <input type="file" name="image">

                        </td>

                    </tr>


                    <tr>

                        <td style="font-weight:600;">Nổi bật</td>

                        <td>

                            <label style="margin-right:10px;">

                                <input <?php if ($featured == "Yes") {
                                    echo "checked";
                                } ?> type="radio" name="featured"
                                    value="Yes"> Yes

                            </label>

                            <label>

                                <input <?php if ($featured == "No") {
                                    echo "checked";
                                } ?> type="radio" name="featured"
                                    value="No"> No

                            </label>

                        </td>

                    </tr>


                    <tr>

                        <td style="font-weight:600;">Hoạt động</td>

                        <td>

                            <label style="margin-right:10px;">

                                <input <?php if ($active == "Yes") {
                                    echo "checked";
                                } ?> type="radio" name="active"
                                    value="Yes"> Yes

                            </label>

                            <label>

                                <input <?php if ($active == "No") {
                                    echo "checked";
                                } ?> type="radio" name="active"
                                    value="No"> No

                            </label>

                        </td>

                    </tr>


                    <tr>

                        <td colspan="2" style="padding-top:10px;">

                            <input type="hidden" name="id" value="<?php echo $id; ?>">

                            <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">


                            <button type="submit" name="submit" style="
padding:8px 18px;
border-radius:999px;
background:#1e90ff;
color:white;
font-size:13px;
font-weight:500;
border:none;
cursor:pointer;
">

                                Cập nhật danh mục

                            </button>


                            <a href="<?php echo SITEURL; ?>admin/manage-category.php" style="
margin-left:8px;
padding:8px 16px;
border-radius:999px;
background:#ecf0f1;
color:#2c3e50;
font-size:13px;
text-decoration:none;
">

                                Quay lại

                            </a>

                        </td>

                    </tr>

                </table>

            </form>

        </div>


        <?php

        if (isset($_POST['submit'])) {

            $id = $_POST['id'];

            $title = $_POST['title'];

            $current_image = $_POST['current_image'];

            $featured = $_POST['featured'];

            $active = $_POST['active'];

            if (isset($_FILES['image']['name'])) {

                $image_name = $_FILES['image']['name'];

                if ($image_name != "") {

                    $image_parts = explode('.', $image_name);

                    $ext = end($image_parts);

                    $image_name = "Food_Category_" . rand(000, 999) . '.' . $ext;

                    $source_path = $_FILES['image']['tmp_name'];

                    $destination_path = "../image/category/" . $image_name;

                    $upload = move_uploaded_file($source_path, $destination_path);

                    if ($upload == false) {

                        $_SESSION['upload'] = "<div class='error'>Failed to Upload Image</div>";

                        header('location: ' . SITEURL . 'admin/manage-category.php');

                        die();

                    }

                    if ($current_image != "") {

                        $remove_path = "../image/category/" . $current_image;

                        $remove = unlink($remove_path);

                        if ($remove == false) {

                            $_SESSION['failed-remove'] = "<div class='error'>Failed to remove current Image</div>";

                            header('location: ' . SITEURL . 'admin/manage-category.php');

                            die();

                        }

                    }

                } else {

                    $image_name = $current_image;

                }

            } else {

                $image_name = $current_image;

            }


            $sql2 = "UPDATE tbl_category SET
title='$title',
image_name='$image_name',
featured='$featured',
active='$active'
WHERE id='$id'
";

            $res = mysqli_query($conn, $sql2);

            if ($res == TRUE) {

                $_SESSION['update'] = "<div class='success'>Cập nhật danh mục thành công!</div>";

                header('location: ' . SITEURL . 'admin/manage-category.php');

            } else {

                $_SESSION['update'] = "<div class='error'>Cập nhật danh mục thất bại!</div>";

                header('location: ' . SITEURL . 'admin/manage-category.php');

            }

        }

        ?>

    </div>
</div>

<?php require 'partials/footer.php'; ?>