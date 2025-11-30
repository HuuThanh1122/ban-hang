<?php
session_start();
include("connect.php");
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM product WHERE id = $id";
$result = mysqli_query($con, $sql);

$product = mysqli_fetch_assoc($result);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'title' => $product['title'],
        'price' => $product['price'],
        'image' => $product['image'],
        'qty' => 1,
        'id' => $product['id']
    ];
    echo "Thêm sản phẩm thành công";
} else {
    $_SESSION['cart'][$id]['qty'] += 1;
    echo "thêm sản phẩm thành công";
}

header("Location:cart.php");
exit();
