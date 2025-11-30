<?php
session_start();
if (!isset($_SESSION['is_login'])) {
    header("Location:login.php");
    exit();
} else {
    $userid = $_SESSION['user_id'];
}
include("connect.php");
$errTitleprd = $errpriceprd = "";
$getTitleprd = $getPriceprd = "";
$errAdd = "";
$errImage = "";
if (isset($_POST['add_product'])) {
    if (empty($_POST['title'])) {
        $errTitleprd = "Title không được trống";
    } else {
        $getTitleprd = $_POST['title'];
    }

    if (empty($_POST['price'])) {
        $errpriceprd = "price không được trống";
    } else {
        $getPriceprd = $_POST['price'];
    }

    if (empty($_FILES['image']['name'])) {
        $errImage = "Vui lòng chọn file";
    } else {
        $NameFile = $_FILES['image']['name'];
        $SizeFile = $_FILES['image']['size'];
        $TamFile = $_FILES['image']['tmp_name'];
        $TypeFile = $_FILES['image']['type'];

        $MaxSize = 1 * 1024 * 1024;
        $AllFile = ['image/jpg', 'image/png', 'image/jpeg'];

        if (!in_array($TypeFile, $AllFile)) {
            $errImage = "Chỉ đc upload file ảnh jpg,png,jpeg";
        } elseif ($SizeFile > $MaxSize) {
            $errImage = "File phải nhỏ hơn 1mb";
        } else {
            if (!is_dir("upload_add")) {
                mkdir("upload_add", 0777, true);
            }
            // Đổi tên file
            $NewName_addprd = time() . "_" . $NameFile;
            // oke sau khi tất cả ok và không bị lỗi Tiến hành upload
            if (move_uploaded_file($TamFile, "upload_add/" . $NewName_addprd)) {
                $sql_addprd = "INSERT INTO product(title,price,image,id_user) VALUES ('$getTitleprd','$getPriceprd','$NewName_addprd','$userid')";
                if (mysqli_query($con, $sql_addprd)) {
                    $errAdd = "Thêm sp thành công";
                    header("Location:my-product.php");
                } else {
                    $errAdd = "Thêm sản phẩm thất bại";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng sản phẩm mới</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 8px #ccc;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2e86de;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1b4f72;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Đăng sản phẩm mới</h2>

        <form action="" method="POST" enctype="multipart/form-data">

            <label>Title sản phẩm:</label>
            <input type="text" name="title" value="<?php echo $getTitleprd ?>" required>
            <p><?php echo $errTitleprd ?></p>
            <label>Giá:</label>
            <input type="number" name="price" value="<?php echo $getPriceprd ?>" required>
            <p><?php echo $errpriceprd ?></p>
            <label>Hình ảnh:</label>
            <input type="file" name="image" required>
            <p><?php echo $errImage ?></p>
            <button type="submit" name="add_product">Đăng sản phẩm</button>
            <p><?php echo $errAdd ?></p>
        </form>

        <a href="my-product.php" class="back-link">⬅ Quay lại My Product</a>
    </div>

</body>

</html>