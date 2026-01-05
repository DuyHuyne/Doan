<?php
session_start();
// dat-hang.php
include "config.php";
$conn = getDBConnection();
$current_page = basename($_SERVER['PHP_SELF']);

/* 1. Lấy ID sản phẩm từ URL */
if (!isset($_GET['id'])) {
    die("Thiếu ID sản phẩm");
}

$id = (int)$_GET['id'];

/* 2. Lấy thông tin sản phẩm từ database */
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Sản phẩm không tồn tại");
}

$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Đặt Hàng - HUY STORE</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    @media (max-width: 576px) {
      .form-control,
      .form-select {
        font-size: 1rem;
      }
      
      .btn {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- FORM ĐẶT HÀNG -->
<div class="container-fluid container-lg py-4 py-md-5 mt-2 mt-md-5">
  <h2 class="text-center mb-3 mb-md-4">🛒 Thông Tin Đặt Hàng</h2>

  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
      <div class="card shadow p-3 p-md-4">

        <!-- THÔNG TIN SẢN PHẨM -->
        <div class="mb-4 pb-4 border-bottom">
          <h5>Sản phẩm:</h5>
          <p class="mb-2"><strong><?php echo $product['product_name']; ?></strong></p>
          <p class="text-danger mb-0">
            Giá: <?php echo number_format($product['price'], 0, ',', '.'); ?> VND
          </p>
        </div>

        <!-- FORM -->
        <form action="process_order.php" method="POST">

          <!-- INPUT ẨN SẢN PHẨM -->
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <input type="hidden" name="product_name" value="<?php echo $product['product_name']; ?>">
          <input type="hidden" name="price" value="<?php echo $product['price']; ?>">

          <!-- THÔNG TIN KHÁCH HÀNG -->
          <div class="mb-3">
            <label class="form-label">Họ và tên *</label>
            <input type="text" name="customer_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Số điện thoại *</label>
            <input type="tel" name="phone" class="form-control" required pattern ="[0-9]{10,15}" title="Vui lòng nhập số điện thoại hợp lệ">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Địa chỉ cụ thể *</label>
            <input type="text" name="address_detail" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phường / Xã *</label>
            <input type="text" name="ward" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Tỉnh / Thành phố *</label>
            <input type="text" name="city" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" value="1" min="1">
          </div>

          <button type="submit" class="btn btn-success w-100">
            HOÀN TẤT ĐẶT HÀNG
          </button>

        </form>

      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; 2025 HUY STORE
</footer>

</body>
</html>
