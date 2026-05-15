<?php
session_start();
include('../includes/config.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['order_id']) && isset($_GET['status'])) {
    $order_id = $_GET['order_id'];
    $status = $_GET['status'];
    
    try {
        // Update order status only - NO EMAIL
        $sql = "UPDATE orders SET order_status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status, $order_id]);
        
        $_SESSION['success'] = "Order status updated successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating order: " . $e->getMessage();
    }
    
    header("Location: orders.php");
    exit();
}
?>