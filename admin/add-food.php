<?php

require_once('../config/constants.php');
require_once('partials/login-check.php');

if (isset($_POST['submit'])) {
    $errors = [];

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price_raw = $_POST['price'] ?? '';
    $category = intval($_POST['category'] ?? 0);

    $featured_raw = $_POST['featured'] ?? '';
    $active_raw = $_POST['active'] ?? '';
    $featured = $featured_raw === 'Yes' ? 'Yes' : ($featured_raw === 'No' ? 'No' : '');
    $active = $active_raw === 'Yes' ? 'Yes' : ($active_raw === 'No' ? 'No' : '');

    if ($title === '' || mb_strlen($title) < 3) {
        $errors[] = "Tên món phải có ít nhất 3 ký tự.";
    }

    if ($description === '' || mb_strlen($description) < 10) {
        $errors[] = "Mô tả phải có ít nhất 10 ký tự.";
    }

    if ($price_raw === '' || !is_numeric($price_raw)) {
        $errors[] = "Vui lòng nhập giá hợp lệ.";
    }

    $price = floatval($price_raw);
    if ($price < 0) {
        $errors[] = "Giá không được nhỏ hơn 0.";
    }

    if ($category <= 0) {
        $errors[] = "Vui lòng chọn danh mục.";
    }

    if ($featured === '') {
        $errors[] = "Vui lòng chọn 'Nổi bật'.";
    }

    if ($active === '') {
        $errors[] = "Vui lòng chọn 'Hoạt động'.";
    }

    $image_name = "";

    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] !== '') {

        $original_name = $_FILES['image']['name'];
        $image_parts = explode('.', $original_name);
        $ext = strtolower(end($image_parts));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];

        if (!in_array($ext, $allowed, true)) {
            $errors[] = "Định dạng ảnh không hợp lệ.";
        } else {

            $image_name = "Food-name-" . rand(0, 9999) . '.' . $ext;

            $source_path = $_FILES['image']['tmp_name'];
            $destination_path = "../image/food/" . $image_name;

            $upload = move_uploaded_file($source_path, $destination_path);

            if ($upload == false) {
                $errors[] = "Tải hình ảnh thất bại.";
            }
        }
    }

    if (!empty($errors)) {

        $_SESSION['form_errors'] = $errors;

        $_SESSION['form_old'] = [
            'title' => $title,
            'description' => $description,
            'price' => $price_raw,
            'category' => $category,
            'featured' => $featured_raw,
            'active' => $active_raw,
        ];

        header('location:add-food.php');
        exit();
    }

    $sql2 = "INSERT INTO tbl_food (title, `description`, price, image_name, category_id, featured, active)
             VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql2);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdssss",
        $title,
        $description,
        $price,
        $image_name,
        $category,
        $featured,
        $active
    );

    $res2 = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    if ($res2) {
        $_SESSION['add'] = "<div class='success'>Thêm món ăn thành công!</div>";
        header('location:manage-food.php');
        exit();
    } else {
        $_SESSION['add'] = "<div class='error'>Thêm món ăn thất bại!</div>";
        header('location:add-food.php');
        exit();
    }
}

include('partials/menu.php');
?>

<div class="main-content">
<div class="wrapper">

<h1 style="margin-bottom:10px;">Thêm món ăn</h1>

<p style="color:#747d8c;margin-bottom:25px;">
Thêm món ăn mới vào hệ thống.
</p>


<div style="
background:#ffffff;
border-radius:12px;
padding:25px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
max-width:750px;
">

<form action="" method="post" enctype="multipart/form-data">

<table style="width:100%;border-collapse:separate;border-spacing:0 14px;font-size:14px;">

<tr>
<td style="width:180px;font-weight:600;">Tên món</td>
<td>
<input type="text" name="title"
value="<?php echo htmlspecialchars($_SESSION['form_old']['title'] ?? ''); ?>"
style="width:100%;padding:8px;border:1px solid #dfe4ea;border-radius:6px;">
</td>
</tr>

<tr>
<td style="font-weight:600;">Mô tả</td>
<td>
<textarea name="description" rows="5"
style="width:100%;padding:8px;border:1px solid #dfe4ea;border-radius:6px;"><?php echo htmlspecialchars($_SESSION['form_old']['description'] ?? ''); ?></textarea>
</td>
</tr>

<tr>
<td style="font-weight:600;">Giá</td>
<td>
<input type="number" name="price"
value="<?php echo htmlspecialchars($_SESSION['form_old']['price'] ?? ''); ?>"
style="width:100%;padding:8px;border:1px solid #dfe4ea;border-radius:6px;">
</td>
</tr>

<tr>
<td style="font-weight:600;">Hình ảnh</td>
<td>
<input type="file" name="image">
</td>
</tr>

<tr>
<td style="font-weight:600;">Danh mục</td>
<td>

<select name="category"
style="width:100%;padding:8px;border:1px solid #dfe4ea;border-radius:6px;">

<?php

$sql = "SELECT * FROM tbl_category WHERE active='Yes'";
$res = mysqli_query($conn,$sql);

$old_category = intval($_SESSION['form_old']['category'] ?? 0);

while($row = mysqli_fetch_assoc($res)){

$id = $row['id'];
$title = $row['title'];

$selected = ($id==$old_category) ? "selected" : "";

?>

<option value="<?php echo $id;?>" <?php echo $selected;?>>
<?php echo htmlspecialchars($title);?>
</option>

<?php } ?>

</select>

</td>
</tr>

<tr>
<td style="font-weight:600;">Nổi bật</td>
<td>

<?php $old_featured = $_SESSION['form_old']['featured'] ?? ''; ?>

<label style="margin-right:10px;">
<input type="radio" name="featured" value="Yes"
<?php if($old_featured=="Yes") echo "checked"; ?>> Yes
</label>

<label>
<input type="radio" name="featured" value="No"
<?php if($old_featured=="No") echo "checked"; ?>> No
</label>

</td>
</tr>

<tr>
<td style="font-weight:600;">Hoạt động</td>
<td>

<?php $old_active = $_SESSION['form_old']['active'] ?? ''; ?>

<label style="margin-right:10px;">
<input type="radio" name="active" value="Yes"
<?php if($old_active=="Yes") echo "checked"; ?>> Yes
</label>

<label>
<input type="radio" name="active" value="No"
<?php if($old_active=="No") echo "checked"; ?>> No
</label>

</td>
</tr>

<tr>
<td colspan="2" style="padding-top:10px;">

<button type="submit" name="submit"
style="padding:8px 18px;border-radius:999px;
background:#1e90ff;color:white;
font-size:13px;font-weight:500;
border:none;cursor:pointer;">

Thêm món ăn

</button>

<a href="manage-food.php"
style="margin-left:8px;
padding:8px 16px;
border-radius:999px;
background:#ecf0f1;
color:#2c3e50;
font-size:13px;
text-decoration:none;">

Quay lại

</a>

</td>
</tr>

</table>

</form>

</div>

<?php
unset($_SESSION['form_old']);

if (isset($_SESSION['form_errors']) && !empty($_SESSION['form_errors'])) {

$errors = $_SESSION['form_errors'];
unset($_SESSION['form_errors']);

$msg = implode("\\n",$errors);

echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

echo "<script>
Swal.fire({
icon:'warning',
title:'Thiếu dữ liệu',
text:'".addslashes($msg)."'
});
</script>";
}
?>

</div>
</div>

<?php include('partials/footer.php'); ?>