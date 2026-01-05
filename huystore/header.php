<?php
// expects: session started, $current_page set
?>
<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="logomoi.png" alt="Logo" width="250" height="65" class="me-2" />
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="d-flex align-items-center ms-auto gap-2">
      <a href="cart.php" class="text-decoration-none">
        <button class="btn btn-outline-light position-relative" id="cartIcon">
          🛒
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">0</span>
        </button>
      </a>

      <?php if (isset($_SESSION['username'])): ?>
        <div class="d-none d-lg-flex align-items-center">
          <span class="navbar-text text-light me-2">Chào <?= htmlspecialchars($_SESSION['username']) ?></span>
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" class="btn btn-warning btn-sm me-1">Admin</a>
          <?php endif; ?>
          <a href="my_orders.php" class="btn btn-outline-light btn-sm me-1">Đơn hàng</a>
          <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
        </div>
      <?php else: ?>
        <div class="d-none d-lg-flex">
          <a href="login.php" class="btn btn-outline-light btn-sm me-1">Đăng nhập</a>
          <a href="register.php" class="btn btn-outline-light btn-sm">Đăng ký</a>
        </div>
      <?php endif; ?>
    </div>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link <?= ($current_page === 'index.php') ? 'active' : '' ?>" href="index.php">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link <?= ($current_page === 'gioi-thieu.php') ? 'active' : '' ?>" href="gioi-thieu.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link <?= ($current_page === 'lien-he.php') ? 'active' : '' ?>" href="lien-he.php">Liên hệ</a></li>
      </ul>

      <form class="d-flex ms-auto my-2 my-lg-0" action="search_products.php" method="GET" role="search">
        <input class="form-control form-control-sm me-2" type="search" name="query" placeholder="Tìm sản phẩm..." aria-label="Search">
        <button class="btn btn-outline-light btn-sm" type="submit">Tìm</button>
      </form>

      <!-- On small screens show auth buttons inside collapse -->
      <div class="d-lg-none mt-2">
        <?php if (isset($_SESSION['username'])): ?>
          <div class="mb-2"><strong><?= htmlspecialchars($_SESSION['username']) ?></strong></div>
          <div class="d-flex gap-2">
            <a href="my_orders.php" class="btn btn-outline-light btn-sm">Đơn hàng</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
          </div>
        <?php else: ?>
          <div class="d-flex gap-2">
            <a href="login.php" class="btn btn-outline-light btn-sm">Đăng nhập</a>
            <a href="register.php" class="btn btn-outline-light btn-sm">Đăng ký</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- small spacer to avoid content hidden under fixed navbar -->
<div style="height:88px;"></div>
