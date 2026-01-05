<?php
include "config.php";
$conn = getDBConnection();

$messages = [];

// 1) Thêm cột stock và is_active vào bảng products nếu chưa có
$check_stock = $conn->query("SHOW COLUMNS FROM products LIKE 'stock'");
if ($check_stock && $check_stock->num_rows === 0) {
    $alter = "ALTER TABLE products ADD COLUMN stock INT DEFAULT 0 AFTER price";
    if ($conn->query($alter)) {
        $messages[] = ['type' => 'success', 'text' => 'Thêm cột stock vào products'];
    } else {
        $messages[] = ['type' => 'danger', 'text' => 'Lỗi thêm stock: '.$conn->error];
    }
} else {
    $messages[] = ['type' => 'info', 'text' => 'Cột stock đã tồn tại'];
}

$check_active = $conn->query("SHOW COLUMNS FROM products LIKE 'is_active'");
if ($check_active && $check_active->num_rows === 0) {
    $alter = "ALTER TABLE products ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER stock";
    if ($conn->query($alter)) {
        $messages[] = ['type' => 'success', 'text' => 'Thêm cột is_active vào products'];
    } else {
        $messages[] = ['type' => 'danger', 'text' => 'Lỗi thêm is_active: '.$conn->error];
    }
} else {
    $messages[] = ['type' => 'info', 'text' => 'Cột is_active đã tồn tại'];
}

// 2) Tạo bảng users nếu chưa có
$check_users = $conn->query("SHOW TABLES LIKE 'users'");
if ($check_users && $check_users->num_rows === 0) {
    $create = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50) NOT NULL DEFAULT 'customer',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($create)) {
        $messages[] = ['type' => 'success', 'text' => 'Tạo bảng users thành công'];
        // Tạo user admin mặc định nếu muốn
        $adminUser = 'admin';
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
        if ($stmt) {
            $stmt->bind_param('ss', $adminUser, $adminPass);
            if ($stmt->execute()) {
                $messages[] = ['type' => 'success', 'text' => 'Tạo tài khoản admin mặc định (admin / admin123)'];
            }
        }
    } else {
        $messages[] = ['type' => 'danger', 'text' => 'Lỗi tạo bảng users: '.$conn->error];
    }
} else {
    $messages[] = ['type' => 'info', 'text' => 'Bảng users đã tồn tại'];
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup Auth</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="p-4">
  <div class="container">
    <h3>Thiết lập Auth & Sản phẩm</h3>
    <?php foreach ($messages as $m): ?>
      <div class="alert alert-<?= $m['type'] ?>"><?= htmlspecialchars($m['text']) ?></div>
    <?php endforeach; ?>
    <a href="index.php" class="btn btn-primary">Quay lại trang chủ</a>
  </div>
</body>
</html>
