<?php
session_start();
include "config.php";
$conn = getDBConnection();

// Lấy thông tin khách hàng
$customer_name  = $_POST['customer_name'];
$phone          = $_POST['phone'];
$email          = $_POST['email'];
$address_detail = $_POST['address_detail'];
$ward           = $_POST['ward'];
$city           = $_POST['city'];
$cart_data      = json_decode($_POST['cart_data'], true);
$user_id        = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Kiểm tra giỏ hàng có sản phẩm không
if (empty($cart_data)) {
    die("Giỏ hàng trống!");
}

$order_id = null;

// Lưu từng sản phẩm trong giỏ hàng vào bảng orders
foreach ($cart_data as $item) {
    $product_id     = (int)$item['id'];
    $product_name   = $item['name'];
    $quantity       = (int)$item['quantity'];
    $price          = (float)$item['price'];
    $status         = 'pending';
    
    $sql = "INSERT INTO orders
    (customer_name, phone, email, address_detail, ward, city,
     product_id, product_name, quantity, price, user_id, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param(
        "ssssssssssss",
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
    
    if (!$stmt->execute()) {
        die("Lỗi lưu đơn hàng: " . $stmt->error);
    }
}

// Xóa giỏ hàng sau khi đặt hàng thành công
echo "<script>
    alert('✓ Đặt hàng thành công! Cảm ơn bạn đã mua hàng!');
    localStorage.setItem('cart', JSON.stringify([]));
    window.location.href='index.php';
</script>";
?>
