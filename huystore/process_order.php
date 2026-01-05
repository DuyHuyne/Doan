<?php
session_start();
include "config.php";
$conn = getDBConnection();

$customer_name  = $_POST['customer_name'];
$phone          = $_POST['phone'];
$email          = $_POST['email'];
$address_detail = $_POST['address_detail'];
$ward           = $_POST['ward'];
$city           = $_POST['city'];
$product_id     = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$product_name   = $_POST['product_name'];
$quantity       = (int)($_POST['quantity'] ?? 0);
$price          = isset($_POST['price']) ? (float)$_POST['price'] : 0.0;
$user_id        = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$status         = 'pending';

$sql = "INSERT INTO orders
(customer_name, phone, email, address_detail, ward, city,
 product_id, product_name, quantity, price, user_id, status)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

$types = "ssssssisidis"; // types for each parameter
$stmt->bind_param(
    $types,
    $customer_name,
    $phone,
    $email,
    $address_detail,
    $ward,
    $city,
    $product_id,
    $product_name,
    $quantity,
    $price,
    $user_id,
    $status
);

if ($stmt->execute()) {
    echo "<script>
        alert('Đặt hàng thành công!');
        window.location.href='index.php';
    </script>";
} else {
    echo "Lỗi lưu đơn hàng: " . htmlspecialchars($stmt->error);
}
?>
