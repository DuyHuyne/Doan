<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Giới thiệu - HUY STORE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Nội dung Giới thiệu -->
<main class="container-fluid container-lg my-4 my-md-5 pt-2 pt-md-3">
  <div class="row">
    <div class="col-12">
      <h2 class="mb-3">Về HUY STORE</h2>
      <p>Chào mừng bạn đến với <strong>HUY STORE</strong> – nơi cung cấp các phụ kiện công nghệ chính hãng, đa dạng và chất lượng.</p>
      <p>Chúng tôi chuyên cung cấp:</p>
      <ul>
        <li>Phụ kiện điện thoại: sạc nhanh, ốp lưng, tai nghe...</li>
        <li>Phụ kiện laptop: chuột, bàn phím, USB, webcam...</li>
        <li>Sản phẩm chất lượng, bảo hành rõ ràng, giá cả hợp lý.</li>
      </ul>
      <p>Với đội ngũ hỗ trợ nhiệt tình và giao hàng toàn quốc, chúng tôi luôn nỗ lực mang lại trải nghiệm mua sắm tốt nhất cho bạn.</p>
    </div>
  </div>
</main>

<!-- Footer -->
<footer class="text-center">
  <p>&copy; 2025 HUY STORE. cảm ơn quý khách </p>
</footer>

</body>
</html>
