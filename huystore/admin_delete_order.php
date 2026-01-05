<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: admin_orders.php');
    exit;
}

$id = (int)$_POST['id'];
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header('Location: admin_orders.php');
    exit;
} else {
    echo "Lỗi xóa đơn hàng: " . $stmt->error;
}
?>
