<?php
session_start();
include("connect.php");

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['user_id'];

// Kiểm tra ID sản phẩm
if (!isset($_GET['id'])) {
    header("Location: my-product.php");
    exit();
}

$product_id = $_GET['id'];

// Xóa sản phẩm nhưng chỉ xóa nếu thuộc về user hiện tại
$sql = "DELETE FROM product WHERE id = '$product_id' AND id_user = '$userid'";
mysqli_query($con, $sql);

// Quay lại trang danh sách
header("Location: my-product.php");
exit();
