<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Liên hệ -  HUY STORE</title>
  <link href="lienhe.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Nội dung liên hệ -->
<main class="container-fluid container-lg my-4 my-md-5 pt-2 pt-md-3">
  <h2 class="mb-3 mb-md-4">Liên hệ với chúng tôi</h2>
  <div class="row gy-4">
    <div class="col-12 col-md-6">
      <form>
        <div class="mb-3">
          <label for="name" class="form-label">Họ và tên</label>
          <input type="text" class="form-control" id="name" placeholder="Nhập họ tên của bạn">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="email@example.com">
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Nội dung</label>
          <textarea class="form-control" id="message" rows="5" placeholder="Nhập lời nhắn của bạn..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100 w-md-auto">Gửi liên hệ</button>
      </form>
    </div>
    <div class="col-12 col-md-6">
      <h5>Thông tin liên hệ</h5>
      <p class="mb-2"><strong>HUY STORE</strong></p>
      <p class="mb-2">Địa chỉ: Trường Đại học Trà Vinh</p>
      <p class="mb-2">Email: 110123107@st.tvu.edu.vn</p>
      <p class="mb-2">Hotline: 0384002506</p>
      <p class="mb-0">Thời gian làm việc: 8h00 - 21h00 (T2 - CN)</p>
    </div>
  </div>
</main>

<!-- Footer -->
<footer class="text-center mt-5">
  <p>&copy; 2025  HUY STORE. cảm ơn quý khách.</p>
</footer>

</body>
</html>
