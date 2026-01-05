<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT id, product_id, product_name, quantity, price, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lịch sử đơn hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Lịch sử đơn hàng</h3>
      <div>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>

    <?php if ($res->num_rows === 0): ?>
      <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
    <?php else: ?>
      <table class="table table-striped">
        <thead><tr><th>#</th><th>Ngày</th><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Trạng thái</th><th>Hành động</th></tr></thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= intval($row['quantity']) ?></td>
            <td><?= number_format($row['price'] * $row['quantity'],0,',','.') ?> VND</td>
            <td><?= status_badge($row['status']) ?></td>
            <td>
              <?php if ($row['status'] === 'pending'): ?>
                <form action="cancel_order.php" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn hủy đơn #<?= $row['id'] ?>?');">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button class="btn btn-sm btn-warning">Hủy</button>
                </form>
              <?php else: ?>
                <span class="text-muted">Không khả dụng</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</body>
</html>
