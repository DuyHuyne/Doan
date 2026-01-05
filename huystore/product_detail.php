<?php
session_start();
include "config.php";
$conn = getDBConnection();

/* Kiểm tra ID */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

/* Truy vấn sản phẩm */
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<h3 style='text-align:center'>Sản phẩm không tồn tại</h3>";
    exit;
}

$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_name']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        @media (max-width: 576px) {
            .card img {
                max-height: 300px;
                object-fit: cover;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="logomoi.png" width="200" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['username'])): ?>
                    <span class="navbar-text text-light">Chào <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="my_orders.php" class="btn btn-outline-light btn-sm me-2">Lịch sử đơn</a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Đăng nhập</a>
                    <a href="register.php" class="btn btn-outline-light btn-sm">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- CHI TIẾT SẢN PHẨM -->
<div class="container-fluid container-lg my-4 my-md-5 pt-2 pt-md-3">
    <div class="row gy-4">
        <div class="col-12 col-md-6">
            <img src="<?php echo $product['image']; ?>"
                 class="img-fluid rounded"
                 alt="<?php echo $product['product_name']; ?>"
                 style="max-height: 400px; object-fit: cover;">
        </div>

        <div class="col-12 col-md-6">
            <h2 class="mb-3"><?php echo $product['product_name']; ?></h2>

            <p class="mt-3 text-muted">
                <?php echo nl2br($product['description']); ?>
            </p>

            <h4 class="text-danger my-3">
                Giá:
                <?php echo number_format($product['price'], 0, ',', '.'); ?> VND
            </h4>

            <div class="mt-4">
                <div class="mb-3">
                    <label for="quantity" class="form-label">Số lượng:</label>
                    <input type="number" id="quantity" class="form-control" value="1" min="1" style="max-width: 120px;">
                </div>
                <div class="d-grid gap-2 gap-md-2">
                    <button class="btn btn-warning" onclick="addToCartDetail(<?= $product['id'] ?>, '<?= addslashes($product['product_name']) ?>', <?= $product['price'] ?>)">
                        🛒 Thêm vào giỏ
                    </button>
                    <a href="dat-hang.php?id=<?php echo $product['id']; ?>"
                       class="btn btn-success">
                        Mua ngay
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        ← Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    &copy; 2025 H&M Store
</footer>

<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCartDetail(productId, productName, price) {
  const quantity = parseInt(document.getElementById('quantity').value);
  
  if (quantity <= 0) {
    alert('Vui lòng nhập số lượng > 0');
    return;
  }
  
  const existing = cart.find(item => item.id === productId);
  if (existing) {
    existing.quantity += quantity;
  } else {
    cart.push({ id: productId, name: productName, price: price, quantity: quantity });
  }
  localStorage.setItem('cart', JSON.stringify(cart));
  alert('✓ Đã thêm ' + quantity + ' sản phẩm vào giỏ hàng!');
}
</script>
</html>
