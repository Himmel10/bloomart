<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get user id from session or cookie (can be null for guest orders)
        $user_id = isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 
                  (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? intval($_COOKIE['user_id']) : null);
    // Get form data with better error checking
    $customer_name = isset($_POST['customerName']) ? trim($_POST['customerName']) : '';
    $customer_phone = isset($_POST['customerPhone']) ? trim($_POST['customerPhone']) : '';
    $customer_email = isset($_POST['customerEmail']) ? trim($_POST['customerEmail']) : '';
    $customer_address = isset($_POST['customerAddress']) ? trim($_POST['customerAddress']) : '';
    $order_date = isset($_POST['orderDate']) ? $_POST['orderDate'] : '';
    $special_instructions = isset($_POST['specialInstructions']) ? trim($_POST['specialInstructions']) : '';
    $cart_data = isset($_POST['cartData']) ? $_POST['cartData'] : '';
    $payment_method = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : '';
    // Default to "Cash on Delivery" if missing or empty
    if (empty($payment_method)) {
        $payment_method = 'Cash on Delivery';
    }
    $normalized_payment_method = strtolower(str_replace(' ', '', $payment_method));

    // Validate required fields FIRST
    $errors = [];
    if (empty($customer_name)) $errors[] = "Name required";
    if (empty($customer_phone)) $errors[] = "Phone required";
    if (empty($order_date)) $errors[] = "Date required";
    if (empty($cart_data)) $errors[] = "Cart empty";
    // Remove payment method required error

    // If any required POST field is missing, do not process
    if (!empty($errors)) {
        header("Location: order_form.php?error=" . urlencode(implode(", ", $errors)));
        exit();
    }

    // Handle payment details based on method
    $payment_details = [];
    $screenshot_path = null;

    if ($normalized_payment_method === 'gcash') {
        $payment_details = [
            'account_name' => trim($_POST['gcashName']),
            'number' => trim($_POST['gcashNumber']),
            'amount' => trim($_POST['gcashAmount']),
            'reference' => trim($_POST['gcashRef'] ?? '')
        ];
        if (isset($_FILES['gcashScreenshot']) && $_FILES['gcashScreenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename = uniqid() . '_' . basename($_FILES['gcashScreenshot']['name']);
            $screenshot_path = $upload_dir . $filename;
            move_uploaded_file($_FILES['gcashScreenshot']['tmp_name'], $screenshot_path);
        }
    } elseif ($normalized_payment_method === 'paymaya') {
        $payment_details = [
            'account_name' => trim($_POST['paymayaName']),
            'number' => trim($_POST['paymayaNumber']),
            'amount' => trim($_POST['paymayaAmount']),
            'reference' => trim($_POST['paymayaRef'] ?? '')
        ];
        if (isset($_FILES['paymayaScreenshot']) && $_FILES['paymayaScreenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename = uniqid() . '_' . basename($_FILES['paymayaScreenshot']['name']);
            $screenshot_path = $upload_dir . $filename;
            move_uploaded_file($_FILES['paymayaScreenshot']['tmp_name'], $screenshot_path);
        }
    } elseif ($normalized_payment_method === 'paypal') {
        $payment_details = [
            'email' => trim($_POST['paypalEmail']),
            'account_name' => trim($_POST['paypalName']),
            'amount' => trim($_POST['paypalAmount']),
            'transaction_id' => trim($_POST['paypalTx'] ?? '')
        ];
        if (isset($_FILES['paypalScreenshot']) && $_FILES['paypalScreenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename = uniqid() . '_' . basename($_FILES['paypalScreenshot']['name']);
            $screenshot_path = $upload_dir . $filename;
            move_uploaded_file($_FILES['paypalScreenshot']['tmp_name'], $screenshot_path);
        }
    } elseif ($normalized_payment_method === 'cashondelivery' || $normalized_payment_method === 'cod') {
        // No payment details or screenshot needed for COD
        $payment_details = [
            'type' => 'Cash on Delivery'
        ];
        $screenshot_path = null;
    } else {
        // Unknown payment method
        header("Location: order_form.php?error=Invalid payment method");
        exit();
    }

    // Parse cart data and calculate totals
    $cart_items = json_decode($cart_data, true);
    $total_amount = 0;
    $total_quantity = 0;
    
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
        $total_quantity += $item['quantity'];
    }
    
    // Connect to database
    $payment_details_json = json_encode($payment_details);
    
    // Prepare SQL query with user_id
    $query = "INSERT INTO orders 
          (user_id, customer_name, customer_phone, customer_email, customer_address, 
           order_date, special_instructions, cart_data, total_amount, total_quantity, payment_method, payment_details, screenshot_path) 
          VALUES 
          (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        header("Location: order_form.php?error=" . urlencode($conn->error));
        exit();
    }

    // Bind parameters (13 parameters total)
    $stmt->bind_param("isssssssdisss", 
        $user_id, 
        $customer_name, 
        $customer_phone, 
        $customer_email, 
        $customer_address, 
        $order_date, 
        $special_instructions, 
        $cart_data, 
        $total_amount, 
        $total_quantity, 
        $payment_method, 
        $payment_details_json, 
        $screenshot_path);
    
    // Execute query
    if ($stmt->execute()) {
        // Clear the cart after successful order
        if (isset($_SESSION['bloomart_cart'])) {
            unset($_SESSION['bloomart_cart']);
        }
        // Prevent form resubmission by redirecting to GET
        header("Location: order_form.php?success=1");
        exit();
    } else {
        header("Location: order_form.php?error=" . urlencode($stmt->error));
        exit();
    }
    $stmt->close();
} else {
    // Only show error if the request method is not POST and not a redirect after success
    header("Location: order_form.php?error=Invalid request method");
    exit();
}
?>
