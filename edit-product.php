<?php
session_start();
include("connect.php");

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['user_id'];

// Lấy ID sản phẩm từ GET
if (!isset($_GET['id'])) {
    header("Location: my-product.php");
    exit();
}

$product_id = $_GET['id'];

// Lấy dữ liệu sản phẩm từ DB
$sql = "SELECT * FROM product WHERE id = '$product_id' AND id_user = '$userid'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) == 0) {
    // Không tìm thấy sản phẩm hoặc không phải của user
    header("Location: my-product.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// Xử lý form khi submit
if (isset($_POST['submit-btn'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];

    // Kiểm tra upload ảnh
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "upload_add/$image");

        $sql_update = "UPDATE product SET title='$title', price='$price', image='$image' WHERE id='$product_id' AND id_user='$userid'";
    } else {
        $sql_update = "UPDATE product SET title='$title', price='$price' WHERE id='$product_id' AND id_user='$userid'";
    }

    mysqli_query($con, $sql_update);
    header("Location: my-product.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="file"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .current-image {
            margin-top: 10px;
            text-align: center;
        }

        .current-image img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .submit-btn {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-btn {
            margin-top: 10px;
            display: inline-block;
            padding: 8px 15px;
            background: #95a5a6;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Chỉnh sửa sản phẩm</h2>

        <form action="" method="POST" enctype="multipart/form-data">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

            <label for="price">Giá</label>
            <input type="number" id="price" name="price" value="<?= $row['price'] ?>" required>

            <label for="image">Hình ảnh mới</label>
            <input type="file" id="image" name="image">

            <div class="current-image">
                <p>Hình ảnh hiện tại:</p>
                <img src="upload_add/<?= $row['image'] ?>" alt="Current Image">
            </div>

            <button type="submit" name="submit-btn" class="submit-btn">Cập nhật sản phẩm</button>
        </form>

        <a href="my-product.php" class="back-btn">⬅ Quay lại danh sách</a>
    </div>
</body>

</html>