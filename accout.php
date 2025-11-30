<?php
session_start();
if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit();
} else {

    $userid = $_SESSION['user_id'];
}
echo $_SESSION['user_name'];

include "connect.php";
$sql = "SELECT * FROM user WHERE id = $userid"; // câu truy vấn
// trả kq về dạng bảng
$result = mysqli_query($con, $sql);
// Trả kq về dạng hàng
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $userEmail = $row['email'];
    $username = $row['name'];
} else {
    echo "Dữ liệu trống";
}

if (isset($_POST['update_info'])) {
    $new_name = $_POST['user_name'];
    $new_email = $_POST['user_email'];

    $update_sql =  "UPDATE user SET name = '$new_name',email = '$new_email' WHERE id = '$userid'"; // Câu sql truy vấn
    // Câu lệnh kết nối với dữ liệu và thực thi
    if (mysqli_query($con, $update_sql)) {


        // Load lại dữ liệu mới

        $username = $new_name;
        $userEmail = $new_email;
        // Cập nhật lại session 
        $_SESSION['username'] = $new_name;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang cá nhân</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
        }

        h2,
        h3 {
            margin: 0 0 10px 0;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar bên trái */
        .menu-left {
            width: 200px;
            background: #fff;
            padding: 20px;
            border-right: 1px solid #ccc;
        }

        .menu-left a {
            display: block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 8px;
            border-radius: 5px;
        }

        .menu-left a:hover {
            background-color: #eee;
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

        /* Nội dung bên phải */
        .content {
            flex-grow: 1;
            padding: 30px;
            background: #fff;
        }

        .content form input[type="text"],
        .content form input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .content form button {
            padding: 10px 20px;
            background-color: #2e86de;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .content form button:hover {
            background-color: #1b4f72;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Sidebar bên trái -->
        <div class="menu-left">
            <a href="account.php">Account</a>
            <a href="add-product.php">Add-product</a>
            <a href="myproduct.php">My Product</a>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>

        <!-- Nội dung bên phải -->
        <div class="content">
            <h2><?php echo $username ?></h2>
            <h3>Thông tin cá nhân</h3>

            <!-- Form cập nhật thông tin -->
            <form action="" method="POST">
                <p>
                    <label>Tên:</label><br>
                    <input type="text" name="user_name" value="<?php echo $username ?>">
                </p>
                <p>
                    <label>Email:</label><br>
                    <input type="email" name="user_email" value="<?php echo $userEmail ?>">
                </p>
                <p>
                    <button type="submit" name="update_info">Cập nhật</button>
                </p>
            </form>

        </div>

    </div>

</body>

</html>