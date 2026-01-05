<?php
session_start();
include "config.php";
$conn = getDBConnection();
$current_page = basename($_SERVER['PHP_SELF']);

// Lấy tham số tìm kiếm
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Xây dựng câu SQL (chỉ tìm theo tên và mô tả)
$sql = "SELECT * FROM products WHERE 1=1";

if (!empty($query)) {
    $query_safe = mysqli_real_escape_string($conn, $query);
    $sql .= " AND (product_name LIKE '%$query_safe%' OR description LIKE '%$query_safe%')";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Tìm kiếm sản phẩm - HUY STORE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        @media (max-width: 767px) {
            .col-md-4 {
                max-width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .col-md-4 {
                max-width: 100%;
            }
            
            .row.g-4 {
                --bs-gutter-x: 0.75rem;
            }
        }
    </style>
</head>
<body>

<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="logomoi.png" alt="Logo" width="250" height="65" class="me-2" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= ($current_page === 'index.php') ? 'active' : '' ?>" href="index.php">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link <?= ($current_page === 'gioi-thieu.php') ? 'active' : '' ?>" href="gioi-thieu.php">Giới thiệu</a></li>
                <li class="nav-item"><a class="nav-link <?= ($current_page === 'lien-he.php') ? 'active' : '' ?>" href="lien-he.php">Liên hệ</a></li>
                <li class="nav-item">
                    <a href="cart.php" class="ms-lg-3">
                        <button class="btn btn-outline-light position-relative" id="cartIcon">
                            🛒
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                                0
                            </span>
                        </button>
                    </a>
                </li>
                <?php if (isset($_SESSION['username'])): ?>
                <li class="nav-item ms-3">
                    <span class="navbar-text text-light me-2">Chào <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="my_orders.php" class="btn btn-outline-light btn-sm me-2">Lịch sử đơn</a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
                </li>
                <?php else: ?>
                <li class="nav-item ms-3">
                    <a href="login.php" class="btn btn-outline-light btn-sm me-2">Đăng nhập</a>
                    <a href="register.php" class="btn btn-outline-light btn-sm">Đăng ký</a>
                </li>
                <?php endif; ?>
            </ul>
            <form class="d-flex ms-3" action="search_products.php" method="GET" role="search">
                <input class="form-control form-control-sm me-2" type="search" name="query" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($query) ?>" aria-label="Search">
                <button class="btn btn-outline-light btn-sm" type="submit">Tìm</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid container-lg my-4 my-md-5 pt-2 pt-md-3">
    <h2 class="text-center mb-3 mb-md-4">Kết quả tìm kiếm</h2>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="row g-3 g-lg-4">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-12 col-sm-6 col-md-4">
                            <div class="card h-100 text-center shadow-sm">
                                <img src="<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['product_name']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($row['product_name']) ?></h5>
                                    
                                    <p class="card-text text-muted">
                                        <?php 
                                            echo mb_substr($row['description'], 0, 60, 'UTF-8') . "..."; 
                                        ?>
                                    </p>
                                    <p class="mt-auto">
                                        <strong class="text-danger">Giá: <?= number_format($row['price'], 0, ',', '.') ?> VND</strong>
                                    </p>
                                    <div class="d-grid gap-2">
                                        <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Xem chi tiết</a>
                                        <button class="btn btn-success btn-sm" onclick="addToCartDynamic({id: <?= $row['id'] ?>, name: '<?= addslashes($row['product_name']) ?>', price: <?= $row['price'] ?>})">+ Giỏ hàng</button>
                                        <a href="dat-hang.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Mua ngay</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12'><div class='alert alert-warning text-center' role='alert'>
                        <h5>Không tìm thấy sản phẩm nào</h5>
                        <p>Thử tìm kiếm với từ khóa khác hoặc xem <a href='index.php'>tất cả sản phẩm</a></p>
                    </div></div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    &copy; 2025 HUY STORE. Cảm ơn quý khách đã tin dùng.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function updateCartCount() {
  const count = cart.reduce((sum, item) => sum + item.quantity, 0);
  const cartCount = document.getElementById('cartCount');
  if (cartCount) cartCount.textContent = count;
}

function addToCartDynamic(product) {
  const existing = cart.find(item => item.id === product.id);
  if (existing) {
    existing.quantity += 1;
  } else {
    cart.push({ ...product, quantity: 1 });
  }
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartCount();
  alert('✓ Đã thêm vào giỏ hàng!');
}

document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
});
</script>
</body>
</html>
