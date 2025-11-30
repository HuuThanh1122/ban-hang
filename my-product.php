<?php
session_start();
if (!isset($_SESSION['is_login'])) {
    header("Location:login.php");
    exit();
} else {
    $userid = $_SESSION['user_id'];
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>My Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .add-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #27ae60;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }

        .edit-btn {
            padding: 6px 12px;
            background: #2980b9;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
        }

        .delete-btn {
            padding: 6px 12px;
            background: #c0392b;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            padding: 20px;
            color: #999;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>My Product</h2>

        <!-- Nút thêm sản phẩm -->
        <a href="add-product.php" class="add-btn">➕ Thêm sản phẩm mới</a>

        <!-- Nếu không có sản phẩm thì dùng dòng này -->
        <!-- <p class="no-data">Bạn chưa có sản phẩm nào.</p> -->

        <table>

            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Title</th>
                <th>Giá</th>
                <th>Hành động</th>
            </tr>

            <?php
            include("connect.php");
            $sql_showPrd = "SELECT * FROM product WHERE id_user = '$userid'";
            $result = mysqli_query($con, $sql_showPrd); // kq dạng bảng
            if (mysqli_num_rows($result) > 0): // dạng hàng
                while ($row = mysqli_fetch_assoc($result)):
            ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img src="upload_add/<?= $row['image'] ?>" alt="image"></td>
                        <td><?= $row['title'] ?></td>
                        <td><?= number_format($row['price']) ?> đ</td>
                        <td>
                            <a href="edit-product.php?id=<?= $row['id'] ?>" class="edit-btn">Sửa</a>
                            <a href="delete-product.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                            <a href="add-to-cart.php?id=<?= $row['id'] ?>" class="add-btn">🛒 Thêm vào giỏ</a>
                        </td>
                    </tr>


                <?php
                endwhile;
            else:
                ?>
                <tr>
                    <td colspan="5" class="no-data">Bạn chưa có sản phẩm nào.</td>
                </tr>
            <?php
            endif;
            ?>
            <!-- Mẫu sản phẩm (dữ liệu giả) -->




        </table>
    </div>

</body>

</html>