<?php
session_start();
include 'config.php';
$conn = getDBConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $price = floatval($_POST['price']);
    $stock = (int)$_POST['stock'];
    $is_active = $_POST['is_active'] ? 1 : 0;

    $stmt = $conn->prepare('UPDATE products SET price = ?, stock = ?, is_active = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('diis', $price, $stock, $is_active, $id);
        // Note: bind types corrected below if necessary
    }
    // Use proper types
    $sql = "UPDATE products SET price = ?, stock = ?, is_active = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('diii', $price, $stock, $is_active, $id);
        if ($stmt->execute()) {
            header('Location: admin_dashboard.php');
            exit;
        } else {
            echo 'Lỗi cập nhật: ' . $stmt->error;
        }
    } else {
        echo 'Lỗi prepare: ' . $conn->error;
    }
}

header('Location: admin_dashboard.php');
exit;
