<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : 
               (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);

    if (!$user_id || !$order_id) {
        echo 'error';
        exit();
    }

    // Check if order exists and belongs to the user
    $query = "SELECT id, order_status FROM orders WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        echo 'error';
        exit();
    }
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo 'error';
        $stmt->close();
        exit();
    }

    $order = $result->fetch_assoc();
    $stmt->close();

    // Only allow cancellation if order is pending
    if ($order['order_status'] !== 'pending') {
        echo 'cannot_cancel';
        exit();
    }

    // Update order status to cancelled
    $update_query = "UPDATE orders SET order_status = 'cancelled' WHERE id = ? AND user_id = ?";
    $update_stmt = $conn->prepare($update_query);
    if (!$update_stmt) {
        echo 'error';
        exit();
    }
    $update_stmt->bind_param("ii", $order_id, $user_id);

    if ($update_stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }
    $update_stmt->close();
    exit();
}

echo 'error';
?>
