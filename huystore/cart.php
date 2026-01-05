<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Giỏ hàng</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <style>
    .cart-img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      margin-right: 15px;
    }
    .cart-item {
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 15px;
      background-color: #f8f9fa;
    }
    .cart-total {
      font-size: 1.3rem;
      font-weight: bold;
      text-align: right;
    }
    
    @media (max-width: 576px) {
      .cart-img {
        width: 60px;
        height: 60px;
        margin-right: 10px;
      }
      
      .cart-item {
        padding: 10px;
        margin-bottom: 10px;
      }
      
      .cart-total {
        font-size: 1.1rem;
        text-align: center;
        margin-top: 1rem;
      }
      
      .d-flex.justify-content-between {
        flex-direction: column;
      }
      
      .d-flex.justify-content-between button,
      .d-flex.justify-content-between a {
        width: 100%;
      }
    }
  </style>
</head>
<body>
<div class="container-fluid container-lg mt-4 mt-md-5 pt-2 pt-md-3">
  <h2 class="mb-4 text-center">Giỏ hàng của bạn</h2>
  <div id="cartItems"></div>
  <div class="cart-total mb-4">
    Tổng tiền: <span id="totalPrice">0</span> VND
  </div>
  <div class="d-flex justify-content-between gap-2 flex-wrap">
    <a href="index.php" class="btn btn-secondary">← Tiếp tục mua hàng</a>
    <button class="btn btn-success btn-lg" onclick="checkoutCart()" id="checkoutBtn" style="display: none;">✓ Đặt hàng</button>
    <button class="btn btn-danger" onclick="clearCart()">Xóa toàn bộ giỏ hàng</button>
  </div>
  <div id="checkoutMessage" style="display: none;" class="alert alert-danger mt-4 text-center">
    Vui lòng thêm sản phẩm vào giỏ hàng trước khi đặt hàng!
  </div>

  <div id="emptyMessage" style="display: none;" class="alert alert-info mt-4 text-center">
    <h5>Giỏ hàng của bạn đang trống</h5>
    <p>Hãy <a href="index.php">quay lại trang chủ</a> để mua sắm</p>
  </div>
</div>

<script>
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  const cartItems = document.getElementById('cartItems');
  const totalPrice = document.getElementById('totalPrice');
  const emptyMessage = document.getElementById('emptyMessage');
  const checkoutBtn = document.getElementById('checkoutBtn');

  function renderCart() {
    cartItems.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
      emptyMessage.style.display = 'block';
      checkoutBtn.style.display = 'none';
      totalPrice.textContent = '0';
      return;
    }

    emptyMessage.style.display = 'none';
    checkoutBtn.style.display = 'block';

    cart.forEach((item, index) => {
      const productDiv = document.createElement('div');
      productDiv.className = 'cart-item d-flex justify-content-between align-items-center flex-wrap';

      total += item.price * item.quantity;

      productDiv.innerHTML = `
        <div class="d-flex align-items-center mb-2 mb-md-0">
          <div>
            <h5 class="mb-1">${item.name}</h5>
            <p class="text-muted mb-2">Đơn giá: <strong>${(item.price).toLocaleString()} VND</strong></p>
            <div class="input-group input-group-sm mt-2" style="width: 140px;">
              <button class="btn btn-outline-secondary" onclick="changeQuantity(${index}, -1)">-</button>
              <input type="text" class="form-control text-center" value="${item.quantity}" readonly>
              <button class="btn btn-outline-secondary" onclick="changeQuantity(${index}, 1)">+</button>
            </div>
          </div>
        </div>
        <div class="text-end">
          <div><strong>${(item.price * item.quantity).toLocaleString()} VND</strong></div>
          <button class="btn btn-sm btn-danger mt-2" onclick="removeItem(${index})">Xóa</button>
        </div>
      `;
      cartItems.appendChild(productDiv);
    });

    totalPrice.textContent = total.toLocaleString();
  }

  function changeQuantity(index, delta) {
    cart[index].quantity += delta;
    if (cart[index].quantity <= 0) {
      cart.splice(index, 1);
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
  }

  function removeItem(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
  }

  function clearCart() {
    if (confirm("Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng?")) {
      cart = [];
      localStorage.setItem('cart', JSON.stringify(cart));
      renderCart();
    }
  }

  function checkoutCart() {
    if (cart.length === 0) {
      alert("Giỏ hàng trống! Vui lòng thêm sản phẩm.");
      return;
    }
    // Chuyển hướng đến trang thanh toán
    window.location.href = 'checkout.php';
  }

  renderCart();
</script>

</body>
</html>
