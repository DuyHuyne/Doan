<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$query = "SELECT id, customer_name, phone, email, address_detail, ward, city, product_id, product_name, quantity, price, user_id, status, created_at FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
if ($result === false) {
  $query_error = mysqli_error($conn);
} else {
  $query_error = null;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý đơn hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Quản lý đơn hàng</h3>
      <div>
        <a href="admin_dashboard.php" class="btn btn-secondary">Quay lại Dashboard</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Ngày</th>
          <th>Khách hàng</th>
          <th>SĐT</th>
          <th>Email</th>
          <th>Địa chỉ</th>
          <th>Sản phẩm</th>
          <th>Số lượng</th>
          <th>Giá</th>
          <th>Tổng</th>
          <th>Trạng thái</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['created_at'] ?? '' ?></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['address_detail']) ?>, <?= htmlspecialchars($row['ward']) ?>, <?= htmlspecialchars($row['city']) ?></td>
          <td><?= htmlspecialchars($row['product_name']) ?> (ID: <?= $row['product_id'] ?>)</td>
          <td><?= intval($row['quantity']) ?></td>
          <td><?= number_format($row['price'],0,',','.') ?> VND</td>
          <td><?= number_format($row['price'] * $row['quantity'],0,',','.') ?> VND</td>
          <td><?= status_badge($row['status']) ?></td>
          <td>
            <a href="admin_edit_order.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Chi tiết / Sửa</a>
            <?php if ($row['status'] !== 'confirmed'): ?>
              <form action="admin_confirm_order.php" method="POST" style="display:inline" onsubmit="return confirm('Xác nhận đã xử lý đơn #<?= $row['id'] ?>?');">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button class="btn btn-sm btn-success">Xác nhận</button>
              </form>
            <?php endif; ?>
            <form action="admin_delete_order.php" method="POST" style="display:inline" onsubmit="return confirm('Xác nhận xóa đơn hàng #<?= $row['id'] ?>?');">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button class="btn btn-sm btn-danger">Xóa</button>
            </form>
          </td>
        </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="12"><?= htmlspecialchars($query_error ?? 'Không có đơn hàng.') ?></td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
