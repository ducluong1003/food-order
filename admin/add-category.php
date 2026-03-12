<?php
require_once('../config/constants.php');
require_once('partials/login-check.php');

if (isset($_POST['submit'])) {

    $errors = [];

    $title = trim($_POST['title'] ?? '');
    $featured_raw = $_POST['featured'] ?? '';
    $active_raw = $_POST['active'] ?? '';

    $featured = $featured_raw === 'Yes' ? 'Yes' : ($featured_raw === 'No' ? 'No' : '');
    $active = $active_raw === 'Yes' ? 'Yes' : ($active_raw === 'No' ? 'No' : '');

    if ($title === '' || mb_strlen($title) < 3) {
        $errors[] = "Tên danh mục phải có ít nhất 3 ký tự.";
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

            $image_name = "Food_Category_" . rand(0, 999) . '.' . $ext;

            $source_path = $_FILES['image']['tmp_name'];
            $destination_path = "../image/category/" . $image_name;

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
            'featured' => $featured_raw,
            'active' => $active_raw
        ];

        header('location:add-category.php');
        exit();
    }

    $sql = "INSERT INTO tbl_category (title,image_name,featured,active)
            VALUES (?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $title,
        $image_name,
        $featured,
        $active
    );

    $res = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    if ($res) {

        $_SESSION['add'] = "<div class='success'>Thêm danh mục thành công!</div>";

        header('location:manage-category.php');
        exit();
    }

    $_SESSION['add'] = "<div class='error'>Thêm danh mục thất bại!</div>";

    header('location:add-category.php');
    exit();
}

require 'partials/menu.php';
?>

<div class="main-content">
    <div class="wrapper">

        <h1 style="margin-bottom:10px;">Thêm danh mục</h1>

        <p style="color:#747d8c;margin-bottom:25px;">
            Thêm danh mục món ăn mới vào hệ thống.
        </p>


        <div style="
background:#ffffff;
border-radius:12px;
padding:25px;
box-shadow:0 4px 14px rgba(0,0,0,0.06);
border:1px solid #ecf0f1;
max-width:650px;
">

            <form action="" method="post" enctype="multipart/form-data" id="addCategoryForm">

                <table style="width:100%;border-collapse:separate;border-spacing:0 14px;font-size:14px;">

                    <tr>
                        <td style="width:180px;font-weight:600;">Tên danh mục</td>
                        <td>
                            <input type="text" name="title" id="check_category_title"
                                value="<?php echo htmlspecialchars($_SESSION['form_old']['title'] ?? ''); ?>"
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
                        <td style="font-weight:600;">Nổi bật</td>
                        <td>

                            <label style="margin-right:10px;">
                                <input type="radio" name="featured" value="Yes" <?php if (($_SESSION['form_old']['featured'] ?? '') == "Yes")
                                    echo "checked"; ?>>
                                Yes
                            </label>

                            <label>
                                <input type="radio" name="featured" value="No" <?php if (($_SESSION['form_old']['featured'] ?? '') == "No")
                                    echo "checked"; ?>>
                                No
                            </label>

                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight:600;">Hoạt động</td>
                        <td>

                            <label style="margin-right:10px;">
                                <input type="radio" name="active" value="Yes" <?php if (($_SESSION['form_old']['active'] ?? '') == "Yes")
                                    echo "checked"; ?>>
                                Yes
                            </label>

                            <label>
                                <input type="radio" name="active" value="No" <?php if (($_SESSION['form_old']['active'] ?? '') == "No")
                                    echo "checked"; ?>>
                                No
                            </label>

                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="padding-top:10px;">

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

                                Thêm danh mục

                            </button>

                            <a href="manage-category.php" style="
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


        <script>

            (function () {

                const errors = <?php echo json_encode($_SESSION['form_errors'] ?? []); ?>;

                if (errors.length > 0) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Thiếu dữ liệu',
                        text: errors.join('\n')
                    });

                }

                <?php unset($_SESSION['form_errors'], $_SESSION['form_old']); ?>

                const form = document.getElementById('addCategoryForm');

                form.addEventListener('submit', function (e) {

                    const title = document.getElementById('check_category_title').value.trim();

                    const featured = document.querySelector('input[name="featured"]:checked');

                    const active = document.querySelector('input[name="active"]:checked');

                    let errs = [];

                    if (title.length < 3) errs.push('Tên danh mục phải có ít nhất 3 ký tự');

                    if (!featured) errs.push('Chọn nổi bật');

                    if (!active) errs.push('Chọn hoạt động');

                    if (errs.length > 0) {

                        e.preventDefault();

                        Swal.fire({
                            icon: 'warning',
                            title: 'Vui lòng kiểm tra',
                            text: errs.join('\n')
                        });

                    }

                });

            })();

        </script>

    </div>
</div>

<?php require 'partials/footer.php'; ?>