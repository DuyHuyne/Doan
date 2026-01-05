<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_orders.php');
    exit;
}

$id = intval($_POST['id']);
$stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
$status = 'confirmed';
$stmt->bind_param('si', $status, $id);
if ($stmt->execute()) {
    echo "<script>alert('Đã xác nhận đơn hàng'); window.location.href='admin_orders.php';</script>";
} else {
    echo "<script>alert('Lỗi'); window.location.href='admin_orders.php';</script>";
}
?>
