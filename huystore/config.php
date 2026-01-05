<?php
// Cấu hình kết nối database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'my_store');

// Tạo kết nối
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Trả về nhãn trạng thái bằng tiếng Việt từ mã trạng thái lưu trong DB
function status_label($code) {
    $map = [
        'pending'   => 'Đang xử lý',
        'confirmed' => 'Đã xác nhận',
        'cancelled' => 'Đã hủy',
        'shipped'   => 'Đang giao',
        'delivered' => 'Đã giao',
    ];
    return isset($map[$code]) ? $map[$code] : $code;
}

// Trả về HTML badge (Bootstrap) cho trạng thái
function status_badge($code) {
    $classMap = [
        'pending'   => 'bg-warning text-dark',
        'confirmed' => 'bg-success',
        'cancelled' => 'bg-secondary',
        'shipped'   => 'bg-info text-dark',
        'delivered' => 'bg-primary',
    ];
    $label = status_label($code);
    $cls = isset($classMap[$code]) ? $classMap[$code] : 'bg-light text-dark';
    return '<span class="badge ' . $cls . '">' . htmlspecialchars($label) . '</span>';
}
?>
