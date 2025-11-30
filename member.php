<?php
session_start();
if (!isset($_SESSION['is_login'])) {
    header("Location:login.php");
    exit;
} else {
    $username = $_SESSION['user_name'];
    $userid = $_SESSION['user_id'];
}


?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang cá nhân</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        .container {
            display: flex;
        }

        .menu-left {
            width: 200px;
            padding: 20px;
            border-right: 1px solid #ccc;
        }

        .menu-left a {
            display: block;
            margin-bottom: 10px;
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        .content {
            padding: 20px;
            flex-grow: 1;
        }

        .logout-btn {
            margin-top: 20px;
            display: inline-block;
            padding: 8px 15px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <h2>Xin chào <?php echo $username ?></h2>

    <div class="container">

        <!-- Menu bên trái -->
        <div class="menu-left">
            <a href="accout.php">Account</a>
            <a href="add-product.php">My Product</a>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>

        <!-- Nội dung bên phải -->
        <div class="content">
            <h3>Thông tin cá nhân</h3>

            <p><strong>ID:</strong><?php echo $userid ?> </p>
            <p><strong>Tên:</strong><?php echo $username ?> </p>

            <p>(Tại đây bạn có thể làm form update thông tin cá nhân…)</p>
        </div>

    </div>

</body>

</html>