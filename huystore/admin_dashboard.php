<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$result = mysqli_query($conn, "SELECT id, product_name, price, stock, is_active FROM products ORDER BY id DESC");

// Thống kê đơn hàng (lấy an toàn — tránh lỗi nếu bảng/cột chưa tồn tại)
$stats = mysqli_query($conn, "SELECT COUNT(*) AS total_orders, SUM(price*quantity) AS total_revenue, SUM(status='pending') AS pending_count, SUM(status='confirmed') AS confirmed_count FROM orders");
if ($stats && ($srow = mysqli_fetch_assoc($stats))) {
  $total_orders = intval($srow['total_orders']);
  $total_revenue = $srow['total_revenue'] ? $srow['total_revenue'] : 0;
  $pending_count = intval($srow['pending_count']);
  $confirmed_count = intval($srow['confirmed_count']);
} else {
  // Fallback values to avoid fatal errors
  $total_orders = 0;
  $total_revenue = 0;
  $pending_count = 0;
  $confirmed_count = 0;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Quản lý sản phẩm</h3>
      <div>
        <a href="admin_orders.php" class="btn btn-info me-2">Quản lý đơn hàng (<?= $pending_count ?> chờ)</a>
        <a href="index.php" class="btn btn-secondary">Xem site</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card p-3">
          <h5>Tổng đơn</h5>
          <p class="display-6"><?= $total_orders ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <h5>Tổng doanh thu</h5>
          <p class="display-6"><?= number_format($total_revenue,0,',','.') ?> VND</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <h5>Đã xử lý / Chờ</h5>
          <p class="display-6"><?= $confirmed_count ?> / <?= $pending_count ?></p>
        </div>
      </div>
    </div>

    <table class="table table-striped">
      <thead><tr><th>#</th><th>Tên</th><th>Giá</th><th>Kho</th><th>Trạng thái</th><th>Hành động</th></tr></thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['product_name']) ?></td>
          <td><?= number_format($row['price'],0,',','.') ?> VND</td>
          <td><?= intval($row['stock']) ?></td>
          <td><?= $row['is_active'] ? 'Còn hàng' : 'Hết hàng' ?></td>
          <td>
            <form action="admin_update_product.php" method="POST" class="d-flex gap-2">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="number" name="price" value="<?= $row['price'] ?>" class="form-control form-control-sm" style="width:120px;">
              <input type="number" name="stock" value="<?= $row['stock'] ?>" class="form-control form-control-sm" style="width:100px;">
              <select name="is_active" class="form-select form-select-sm" style="width:120px;">
                <option value="1" <?= $row['is_active'] ? 'selected' : '' ?>>Còn</option>
                <option value="0" <?= !$row['is_active'] ? 'selected' : '' ?>>Hết</option>
              </select>
              <button class="btn btn-primary btn-sm">Lưu</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
