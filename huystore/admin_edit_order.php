<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle update
    $id = (int)$_POST['id'];
    $customer_name  = $_POST['customer_name'];
    $phone          = $_POST['phone'];
    $email          = $_POST['email'];
    $address_detail = $_POST['address_detail'];
    $ward           = $_POST['ward'];
    $city           = $_POST['city'];
    $product_id     = (int)$_POST['product_id'];
    $product_name   = $_POST['product_name'];
    $quantity       = (int)$_POST['quantity'];
    $price          = (float)$_POST['price'];

    $sql = "UPDATE orders SET customer_name=?, phone=?, email=?, address_detail=?, ward=?, city=?, product_id=?, product_name=?, quantity=?, price=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssisidi", $customer_name, $phone, $email, $address_detail, $ward, $city, $product_id, $product_name, $quantity, $price, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật thành công'); window.location.href='admin_orders.php';</script>";
        exit;
    } else {
        $error = 'Lỗi cập nhật: ' . $stmt->error;
    }
}

// GET: show form
$order = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT id, customer_name, phone, email, address_detail, ward, city, product_id, product_name, quantity, price FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $order = $res->fetch_assoc();
    if (!$order) {
        die('Không tìm thấy đơn hàng');
    }
} else {
    die('ID đơn hàng không hợp lệ');
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chi tiết đơn hàng #<?= $order['id'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Chi tiết đơn hàng #<?= $order['id'] ?></h3>
      <div>
        <a href="admin_orders.php" class="btn btn-secondary">Quay lại</a>
      </div>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="id" value="<?= $order['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Tên khách hàng</label>
        <input name="customer_name" class="form-control" value="<?= htmlspecialchars($order['customer_name']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">SĐT</label>
        <input name="phone" class="form-control" value="<?= htmlspecialchars($order['phone']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" class="form-control" value="<?= htmlspecialchars($order['email']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input name="address_detail" class="form-control" value="<?= htmlspecialchars($order['address_detail']) ?>">
      </div>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Phường/Xã</label><input name="ward" class="form-control" value="<?= htmlspecialchars($order['ward']) ?>"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Tỉnh/TP</label><input name="city" class="form-control" value="<?= htmlspecialchars($order['city']) ?>"></div>
      </div>

      <hr>
      <div class="mb-3">
        <label class="form-label">Product ID</label>
        <input name="product_id" class="form-control" value="<?= htmlspecialchars($order['product_id']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input name="product_name" class="form-control" value="<?= htmlspecialchars($order['product_name']) ?>">
      </div>
      <div class="row">
        <div class="col-md-3 mb-3"><label class="form-label">Số lượng</label><input name="quantity" type="number" class="form-control" value="<?= intval($order['quantity']) ?>"></div>
        <div class="col-md-3 mb-3"><label class="form-label">Giá (VND)</label><input name="price" type="number" step="0.01" class="form-control" value="<?= htmlspecialchars($order['price']) ?>"></div>
      </div>

      <button class="btn btn-primary">Lưu thay đổi</button>
    </form>
  </div>
</body>
</html>
