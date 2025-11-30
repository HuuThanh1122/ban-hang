<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
};

if (isset($_POST['action'])) {
    $action = $_POST['action'];
} else {
    $action = '';
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    $id = '';
}

if (isset($_POST['qty'])) {
    $qty = $_POST['qty'];
} else {
    $qty = '';
}

if ($id === "") {
    echo "Không có id sản phẩm";
    exit();
}

// Xử lý dữ liệu + - và xoá đã đc gửi tới

if ($action === "tang_sl") {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']++;
    }
    echo "Tăng số lượng thành công";
} elseif ($action === "giam_sl") {
    if (isset($_SESSION['cart'][$id]) && $_SESSION['cart'][$id]['qty'] > 1) {
        $_SESSION['cart'][$id]['qty']--;
    }
    echo "Giảm số lượng thành công";
} elseif ($action === "delete") {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    echo "Xoá thành công";
} else {
    echo "Hành động không hợp lệ";
}
