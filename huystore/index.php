<?php
session_start();
include "config.php";
// Giả sử hàm getDBConnection() đã được định nghĩa trong config.php
// Nếu không, bạn có thể dùng trực tiếp biến $conn từ mysqli_connect
$conn = getDBConnection();
// Xác định trang hiện tại để gán class active cho navbar
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>HUY STORE - Trang Chủ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        #productCarousel {
            margin-top: 88px;
        }
        
        #productCarousel .carousel-item img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
            aspect-ratio: 16 / 6;
        }
        
        @media (max-width: 992px) {
            #productCarousel .carousel-item img {
                aspect-ratio: 16 / 8;
            }
        }
        
        @media (max-width: 576px) {
            #productCarousel .carousel-item img {
                aspect-ratio: 4 / 3;
            }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="anhslide.png" class="d-block w-100" alt="Banner 1">
        </div>
        <div class="carousel-item">
            <img src="anhphukien.png" class="d-block w-100" alt="Banner 2">
        </div>
        <div class="carousel-item">
            <img src="anhsanpham6.png" class="d-block w-100" alt="Banner 3">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container-fluid container-lg my-4 my-md-5">
    <h2 class="text-center mb-3 mb-md-4">Danh sách sản phẩm</h2>
    
    <!-- (Danh mục đã bị bỏ) -->

    <div class="row g-3 g-lg-4">

    <?php
    $sql = "SELECT * FROM products";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                <div class="card h-100 text-center shadow-sm">
                    <img src="<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['product_name'] ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $row['product_name'] ?></h5>
                        <p class="card-text text-muted">
                            <?php 
                                // Cắt ngắn mô tả nếu quá dài để đều khung card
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
        echo "<div class='col-12 text-center'><p>Chưa có sản phẩm nào được cập nhật.</p></div>";
    }
    ?>

    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    &copy; 2025 HUY STORE. Cảm ơn quý khách đã tin dùng.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Khởi tạo giỏ hàng từ localStorage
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
  
  // Hiển thị thông báo
  alert('✓ Đã thêm vào giỏ hàng!');
}

document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
});
</script>
</html>