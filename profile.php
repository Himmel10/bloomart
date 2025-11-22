<?php
session_start();
require_once 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Orders - BloomArt</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="main">
  <div class="profile-container-new">
    <!-- Hero Section -->
    <div class="profile-hero-new">
      <div class="profile-hero-content">
        <i class="fas fa-gift"></i>
        <h1>My Orders</h1>
        <p>Track and manage your beautiful BloomArt creations</p>
      </div>
    </div>

    <!-- Orders Section -->
    <div class="profile-content-new">
      <?php
      $user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);
      if (!$user_id) {
        echo '<div class="empty-state">';
        echo '<div class="empty-icon"><i class="fas fa-lock"></i></div>';
        echo '<h2>Please Log In</h2>';
        echo '<p>Sign in to view your orders and track your purchases</p>';
        echo '<a href="signin.php" class="btn-modern"><i class="fas fa-sign-in-alt"></i> Sign In</a>';
        echo '</div>';
      } else {
        $orders = [];
        $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
        $stmt = $conn->prepare($query);
        if ($stmt) {
          $stmt->bind_param("i", $user_id);
          $stmt->execute();
          $result = $stmt->get_result();
          $orders = $result->fetch_all(MYSQLI_ASSOC);
          $stmt->close();
        }
        if (count($orders) === 0) {
          echo '<div class="empty-state">';
          echo '<div class="empty-icon"><i class="fas fa-shopping-bag"></i></div>';
          echo '<h2>No Orders Yet</h2>';
          echo '<p>Start creating beautiful moments with BloomArt</p>';
          echo '<a href="product.php" class="btn-modern"><i class="fas fa-shopping-cart"></i> Shop Now</a>';
          echo '</div>';
        } else {
          echo '<div class="orders-list-new">';
          foreach ($orders as $order) {
            $cart = json_decode($order['cart_data'], true);
            $items = array_map(function($item) {
              return htmlspecialchars($item['name']) . ' ×' . $item['quantity'];
            }, $cart);
            $statusClass = 'status-' . strtolower($order['order_status']);
            $canCancel = ($order['order_status'] === 'pending');
            
            echo '<div class="order-item-new">';
            echo '<div class="order-item-header">';
            echo '<div class="order-info">';
            echo '<div class="order-number-icon">';
            echo '<i class="fas fa-box"></i>';
            echo '<h3>#' . $order['id'] . '</h3>';
            echo '</div>';
            echo '<span class="order-date-new"><i class="fas fa-calendar"></i> ' . htmlspecialchars($order['order_date']) . '</span>';
            echo '</div>';
            echo '<div class="order-header-right">';
            echo '<span class="order-status-new ' . $statusClass . '">';
            if ($order['order_status'] === 'completed') {
              echo '<i class="fas fa-check-circle"></i> Completed';
            } elseif ($order['order_status'] === 'pending') {
              echo '<i class="fas fa-hourglass-start"></i> Pending';
            } else {
              echo '<i class="fas fa-times-circle"></i> Cancelled';
            }
            echo '</span>';
            echo '</div>';
            echo '</div>';
            
            echo '<div class="order-item-body">';
            echo '<div class="order-items-list">';
            echo '<i class="fas fa-flower"></i> <strong>Items:</strong>';
            echo '<ul class="items-ul">';
            foreach ($items as $item) {
              echo '<li>' . $item . '</li>';
            }
            echo '</ul>';
            echo '</div>';
            
            echo '<div class="order-details-grid">';
            echo '<div class="detail-box">';
            echo '<i class="fas fa-user"></i>';
            echo '<strong>Recipient</strong>';
            echo '<p>' . htmlspecialchars($order['customer_name']) . '</p>';
            echo '</div>';
            echo '<div class="detail-box">';
            echo '<i class="fas fa-phone"></i>';
            echo '<strong>Phone</strong>';
            echo '<p>' . htmlspecialchars($order['customer_phone']) . '</p>';
            echo '</div>';
            echo '<div class="detail-box">';
            echo '<i class="fas fa-map-marker-alt"></i>';
            echo '<strong>Address</strong>';
            echo '<p>' . htmlspecialchars($order['customer_address']) . '</p>';
            echo '</div>';
            echo '<div class="detail-box">';
            echo '<i class="fas fa-credit-card"></i>';
            echo '<strong>Payment</strong>';
            echo '<p>' . htmlspecialchars($order['payment_method']) . '</p>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            
            echo '<div class="order-item-footer">';
            echo '<div class="order-total-section">';
            echo '<span class="total-label">Total Amount</span>';
            echo '<div class="order-amount">₱' . number_format($order['total_amount'], 2) . '</div>';
            echo '</div>';
            if ($canCancel) {
              echo '<button class="btn-cancel" onclick="cancelOrder(' . $order['id'] . ')" title="Cancel this order">';
              echo '<i class="fas fa-ban"></i> Cancel Order';
              echo '</button>';
            }
            echo '</div>';
            echo '</div>';
          }
          echo '</div>';
        }
      }
      ?>
    </div>
  </div>
</main>
<?php include 'footer.php'; ?>

<script>
function cancelOrder(orderId) {
  if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
    const formData = new FormData();
    formData.append('order_id', orderId);

    fetch('cancel_order.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      if (data === 'success') {
        alert('Order cancelled successfully!');
        location.reload();
      } else if (data === 'cannot_cancel') {
        alert('This order cannot be cancelled. Only pending orders can be cancelled.');
      } else {
        alert('Error cancelling order. Please try again.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    });
  }
}
</script>
</body>
</html>
