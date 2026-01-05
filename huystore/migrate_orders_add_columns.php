<?php
// Run this once to add user_id, status, created_at to orders table
include 'config.php';
$conn = getDBConnection();

$messages = [];

// Check if orders table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'orders'");
if ($tableCheck && $tableCheck->num_rows === 0) {
    $messages[] = ['type' => 'warning', 'text' => 'Bảng orders chưa tồn tại'];
} else {
    // Add user_id column
    $checks = $conn->query("SHOW COLUMNS FROM orders LIKE 'user_id'");
    if ($checks && $checks->num_rows === 0) {
        if ($conn->query("ALTER TABLE orders ADD COLUMN user_id INT NOT NULL DEFAULT 0")) {
            $messages[] = ['type' => 'success', 'text' => 'Thêm cột user_id vào orders'];
        } else {
            $messages[] = ['type' => 'danger', 'text' => 'Lỗi thêm user_id: '.$conn->error];
        }
    } else {
        $messages[] = ['type' => 'info', 'text' => 'Cột user_id đã tồn tại'];
    }

    // Add status column
    $checks = $conn->query("SHOW COLUMNS FROM orders LIKE 'status'");
    if ($checks && $checks->num_rows === 0) {
        if ($conn->query("ALTER TABLE orders ADD COLUMN status VARCHAR(50) NOT NULL DEFAULT 'pending'")) {
            $messages[] = ['type' => 'success', 'text' => 'Thêm cột status vào orders'];
        } else {
            $messages[] = ['type' => 'danger', 'text' => 'Lỗi thêm status: '.$conn->error];
        }
    } else {
        $messages[] = ['type' => 'info', 'text' => 'Cột status đã tồn tại'];
    }

    // Add created_at column
    $checks = $conn->query("SHOW COLUMNS FROM orders LIKE 'created_at'");
    if ($checks && $checks->num_rows === 0) {
        if ($conn->query("ALTER TABLE orders ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP")) {
            $messages[] = ['type' => 'success', 'text' => 'Thêm cột created_at vào orders'];
        } else {
            $messages[] = ['type' => 'danger', 'text' => 'Lỗi thêm created_at: '.$conn->error];
        }
    } else {
        $messages[] = ['type' => 'info', 'text' => 'Cột created_at đã tồn tại'];
    }
}

$conn->close();

// Display results
echo "<!DOCTYPE html>\n";
echo "<html lang='vi'>\n";
echo "<head>\n";
echo "  <meta charset='utf-8'>\n";
echo "  <meta name='viewport' content='width=device-width, initial-scale=1'>\n";
echo "  <title>Migration Orders</title>\n";
echo "  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'>\n";
echo "  <link rel='stylesheet' href='style.css'>\n";
echo "</head>\n";
echo "<body class='p-4'>\n";
echo "  <div class='container'>\n";
echo "    <h3>Cập nhật cơ sở dữ liệu Orders</h3>\n";
foreach ($messages as $m) {
    echo "    <div class='alert alert-".$m['type']."'>".htmlspecialchars($m['text'])."</div>\n";
}
echo "    <a href='index.php' class='btn btn-primary'>Quay lại trang chủ</a>\n";
echo "  </div>\n";
echo "</body>\n";
echo "</html>\n";
?>
