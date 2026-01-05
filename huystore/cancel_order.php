<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = intval($_SESSION['user_id']);
$id = intval($_POST['id']);

// Only allow cancel when status is pending
$stmt = $conn->prepare('SELECT status FROM orders WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo "<script>alert('Không tìm thấy đơn hàng'); window.location.href='my_orders.php';</script>";
    exit;
}
$row = $res->fetch_assoc();
if ($row['status'] !== 'pending') {
    echo "<script>alert('Đơn hàng không thể hủy'); window.location.href='my_orders.php';</script>";
    exit;
}

$del = $conn->prepare('UPDATE orders SET status = ? WHERE id = ? AND user_id = ?');
$cancel_status = 'cancelled';
$del->bind_param('sii', $cancel_status, $id, $user_id);
if ($del->execute()) {
    echo "<script>alert('Đã hủy đơn hàng'); window.location.href='my_orders.php';</script>";
} else {
    echo "<script>alert('Lỗi khi hủy'); window.location.href='my_orders.php';</script>";
}
?>
