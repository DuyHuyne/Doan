<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Thanh Toán - HUY STORE</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    .order-summary {
      background-color: #f8f9fa;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
    }
    .summary-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #ddd;
    }
    .summary-total {
      font-size: 1.5rem;
      font-weight: bold;
      color: #dc3545;
      padding: 10px 0;
      margin-top: 10px;
    }
    
    @media (max-width: 576px) {
      .summary-item {
        font-size: 0.9rem;
      }
      
      .summary-total {
        font-size: 1.2rem;
      }
      
      .form-control,
      .form-select {
        font-size: 1rem;
      }
      
      .btn {
        font-size: 0.95rem;
        padding: 0.5rem 1rem;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- FORM THANH TOÁN -->
<div class="container-fluid container-lg py-4 py-md-5 mt-2 mt-md-5">
  <h2 class="text-center mb-3 mb-md-4">🛒 Thanh Toán Đơn Hàng</h2>

  <div class="row g-3 g-lg-4">
    <div class="col-12 col-lg-8 order-lg-1">
      <!-- FORM NHẬP THÔNG TIN -->
      <div class="card shadow p-3 p-md-4">
        <h5 class="mb-3 mb-md-4">Thông Tin Giao Hàng</h5>

        <form action="process_cart_order.php" method="POST" id="checkoutForm">

          <!-- THÔNG TIN KHÁCH HÀNG -->
          <div class="mb-3">
            <label class="form-label">Họ và tên *</label>
            <input type="text" name="customer_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Số điện thoại *</label>
            <input type="tel" name="phone" class="form-control" required pattern="[0-9]{10,15}" title="Vui lòng nhập số điện thoại hợp lệ">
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

          <!-- INPUT ẨN CHỈ LƯU DATA GIỎ HÀNG -->
          <input type="hidden" name="cart_data" id="cartData" value="">

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success btn-lg">
              ✓ HOÀN TẤT ĐẶT HÀNG
            </button>
            <a href="cart.php" class="btn btn-secondary">
              ← Quay lại giỏ hàng
            </a>
          </div>

        </form>
      </div>
    </div>

    <div class="col-12 col-lg-4 order-lg-2">
      <!-- TÓM TẮT ĐƠN HÀNG -->
      <div class="card shadow">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">Tóm Tắt Đơn Hàng</h5>
        </div>
        <div class="card-body">
          <div id="cartSummary"></div>
          <div class="summary-total" id="totalDisplay">
            Tổng tiền: 0 VND
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; 2025 HUY STORE
</footer>

<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function displaySummary() {
  const cartSummary = document.getElementById('cartSummary');
  const totalDisplay = document.getElementById('totalDisplay');
  cartSummary.innerHTML = '';
  let total = 0;

  if (cart.length === 0) {
    cartSummary.innerHTML = '<p class="text-muted">Giỏ hàng trống</p>';
    totalDisplay.textContent = 'Tổng tiền: 0 VND';
    return;
  }

  cart.forEach((item) => {
    const itemTotal = item.price * item.quantity;
    total += itemTotal;

    cartSummary.innerHTML += `
      <div class="summary-item">
        <div>
          <strong>${item.name}</strong><br>
          <small class="text-muted">${item.quantity} x ${item.price.toLocaleString()} VND</small>
        </div>
        <div class="text-end">
          <strong>${itemTotal.toLocaleString()} VND</strong>
        </div>
      </div>
    `;
  });

  totalDisplay.innerHTML = `
    Tổng tiền: <strong>${total.toLocaleString()}</strong> VND
  `;

  // Lưu giỏ hàng vào hidden input
  document.getElementById('cartData').value = JSON.stringify(cart);
}

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
  if (cart.length === 0) {
    e.preventDefault();
    alert('Giỏ hàng của bạn đang trống!');
    return false;
  }
});

displaySummary();
</script>

</body>
</html>
