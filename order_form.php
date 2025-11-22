<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BloomArt - Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
session_start();
$user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);
?>
<?php include 'header.php'; ?>
?>

<main class="main">
  <div class="order-form-wrapper">
    <div class="order-form-header">
      <h1>🛍️ Complete Your Order</h1>
      <p>Review your selection and provide delivery details</p>
    </div>

    <div class="order-container">
      <!-- Cart Summary (Left Sidebar) -->
      <aside class="cart-summary">
        <h3>📦 Order Summary</h3>
        <div id="cart-products" class="cart-items-display"></div>
      </aside>

      <!-- Checkout Form (Main Content) -->
      <div class="checkout-form-section">
        <form id="orderForm" action="process_order.php" method="POST" enctype="multipart/form-data" class="modern-form">
          
          <!-- Customer Information Section -->
          <div class="form-section">
            <h2 class="section-title">📋 Customer Information</h2>
            
            <div class="form-row">
              <div class="form-group">
                <label for="customerName" class="required">Full Name</label>
                <input type="text" id="customerName" name="customerName" placeholder="Your full name" required />
              </div>
              <div class="form-group">
                <label for="customerPhone" class="required">Phone Number</label>
                <input type="tel" id="customerPhone" name="customerPhone" placeholder="Your phone number" required />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="customerEmail">Email Address</label>
                <input type="email" id="customerEmail" name="customerEmail" placeholder="your@email.com" />
              </div>
              <div class="form-group">
                <label for="orderDate" class="required">Desired Delivery Date</label>
                <input type="date" id="orderDate" name="orderDate" required min="<?php echo date('Y-m-d'); ?>" />
              </div>
            </div>

            <div class="form-group">
              <label for="customerAddress" class="required">Delivery Address</label>
              <textarea id="customerAddress" name="customerAddress" placeholder="Street, city, zip code" rows="3" required></textarea>
            </div>
          </div>

          <!-- Delivery Preferences Section -->
          <div class="form-section">
            <h2 class="section-title">🚚 Delivery Preferences</h2>
            
            <div class="form-row">
              <div class="form-group">
                <label for="deliveryTime">Preferred Delivery Time</label>
                <select id="deliveryTime" name="deliveryTime">
                  <option value="">Any time</option>
                  <option value="morning">Morning (9 AM - 12 PM)</option>
                  <option value="afternoon">Afternoon (12 PM - 5 PM)</option>
                  <option value="evening">Evening (5 PM - 8 PM)</option>
                </select>
              </div>
              <div class="form-group">
                <label for="paymentmethod" class="required">Payment Method</label>
                <select id="paymentmethod" name="paymentmethod" required>
                  <option value="">Select a payment method</option>
                  <option value="Cod">Cash on Delivery (COD)</option>
                  <option value="PayMaya">PayMaya</option>
                  <option value="Gcash">GCash</option>
                  <option value="Paypal">PayPal</option>
                </select>
              </div>
            </div>

            <div id="paymentDetails" class="payment-section"></div>

            <div class="form-group">
              <label for="specialInstructions">Special Instructions</label>
              <textarea id="specialInstructions" name="specialInstructions" placeholder="Any special requests or gift messages" rows="3"></textarea>
            </div>
          </div>

          <!-- Hidden cart data -->
          <input type="hidden" id="cartData" name="cartData" />

          <!-- Form Actions -->
          <div class="form-actions">
            <button type="submit" class="submit-btn" id="submitOrderBtn">💳 Complete Order</button>
            <a href="product.php" class="cancel-btn">← Continue Shopping</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Success Modal -->
  <div id="successModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
      <span class="modal-close">&times;</span>
      <h2>✅ Thank You!</h2>
      <p>Your order has been successfully submitted.</p>
      <p class="modal-subtext">We'll process your order and contact you soon with delivery details.</p>
      <button class="modal-button">Continue to Home</button>
    </div>
  </div>
</main>

<script>
  // Check for success parameter in URL
  const urlParams = new URLSearchParams(window.location.search);
  
  // Show success modal function
  function showSuccessModal() {
    const modal = document.getElementById('successModal');
    if (modal) {
      modal.style.display = 'block';
      const closeBtn = modal.querySelector('.modal-close');
      const overlay = modal.querySelector('.modal-overlay');
      const continueBtn = modal.querySelector('.modal-button');
      
      if (closeBtn) {
        closeBtn.addEventListener('click', () => {
          modal.style.display = 'none';
          // Clear the success parameter from URL
          window.history.replaceState({}, document.title, 'order_form.php');
        });
      }
      if (overlay) {
        overlay.addEventListener('click', () => {
          modal.style.display = 'none';
          window.history.replaceState({}, document.title, 'order_form.php');
        });
      }
      if (continueBtn) {
        continueBtn.addEventListener('click', () => {
          localStorage.removeItem('bloomart_cart');
          window.location.href = 'index.php';
        });
      }
    }
  }

  // Wait for DOM to be ready before accessing elements
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Success param:', urlParams.get('success'));
    
    // Check for success or error parameters in URL
    if (urlParams.get('success') === '1') {
      console.log('Showing success modal');
      // Clear cart from localStorage for new orders
      localStorage.removeItem('bloomart_cart');
      
      setTimeout(() => {
        showSuccessModal();
      }, 300);
    }

    // Show error message if any
    const errorMsg = urlParams.get('error');
    if (errorMsg) {
      alert("Error: " + decodeURIComponent(errorMsg));
    }

    // Load cart from localStorage
    const cartProductsDiv = document.getElementById("cart-products");
    const cartDataInput = document.getElementById("cartData");
    
    if (!cartDataInput) {
      console.error("cartData input element not found!");
    }
    
    const rawCartData = localStorage.getItem("bloomart_cart");
    console.log("Raw cart data from localStorage:", rawCartData);
    
    const savedCart = rawCartData ? JSON.parse(rawCartData) : [];
    console.log("Parsed savedCart:", savedCart);
    
    // ALWAYS set cartData in hidden input
    const cartDataToSet = JSON.stringify(savedCart);
    console.log("Setting cartData to:", cartDataToSet);
    if (cartDataInput) {
      cartDataInput.value = cartDataToSet;
      console.log("cartData value after setting:", cartDataInput.value);
    }
    
    if (savedCart.length === 0) {
      cartProductsDiv.innerHTML = '<div class="empty-cart">Your cart is empty. <a href="product.php">Add products</a></div>';
    } else {
      let tableHTML = '<table><thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead><tbody>';
      let total = 0;
      savedCart.forEach(item => {
        tableHTML += `<tr><td>${item.name}</td><td>${item.quantity}</td><td>₱${(item.price * item.quantity).toFixed(2)}</td></tr>`;
        total += item.price * item.quantity;
      });
      tableHTML += `<tr class="subtotal-row"><td colspan="2">Subtotal</td><td>₱${total.toFixed(2)}</td></tr></tbody></table>`;
      cartProductsDiv.innerHTML = tableHTML;
    }

    // Form submission
    document.getElementById("orderForm").addEventListener("submit", function(e) {
      const errors = [];
      const paymentmethod = document.getElementById("paymentmethod");
      
      if (savedCart.length === 0) errors.push("Your cart is empty.");
      if (!document.getElementById("customerName").value.trim()) errors.push("Name is required.");
      if (!document.getElementById("customerPhone").value.trim()) errors.push("Phone is required.");
      if (!paymentmethod.value) errors.push("Select a payment method.");

      // Validate payment method fields
      const method = paymentmethod.value;
      if (method === "Gcash") {
        if (!document.getElementById("gcashName")?.value.trim()) errors.push("GCash account name is required.");
        if (!document.getElementById("gcashNumber")?.value.trim()) errors.push("GCash number is required.");
        if (!document.getElementById("gcashAmount")?.value.trim()) errors.push("GCash amount is required.");
        if (!document.getElementById("gcashScreenshot")?.files.length) errors.push("GCash screenshot is required.");
      } else if (method === "PayMaya") {
        if (!document.getElementById("paymayaName")?.value.trim()) errors.push("PayMaya account name is required.");
        if (!document.getElementById("paymayaNumber")?.value.trim()) errors.push("PayMaya number is required.");
        if (!document.getElementById("paymayaAmount")?.value.trim()) errors.push("PayMaya amount is required.");
        if (!document.getElementById("paymayaScreenshot")?.files.length) errors.push("PayMaya screenshot is required.");
      } else if (method === "Paypal") {
        if (!document.getElementById("paypalEmail")?.value.trim()) errors.push("PayPal email is required.");
        if (!document.getElementById("paypalName")?.value.trim()) errors.push("PayPal name is required.");
        if (!document.getElementById("paypalAmount")?.value.trim()) errors.push("PayPal amount is required.");
        if (!document.getElementById("paypalScreenshot")?.files.length) errors.push("PayPal screenshot is required.");
      }

      if (errors.length > 0) {
        e.preventDefault();
        alert("Please fix the following errors:\n• " + errors.join("\n• "));
        return;
      }

      // cartData is already set during initialization, but ensure it's there
      const cartDataInput = document.getElementById("cartData");
      if (!cartDataInput.value || cartDataInput.value === '[]') {
        // If still empty, try to get fresh data from localStorage
        const freshCart = JSON.parse(localStorage.getItem("bloomart_cart")) || [];
        cartDataInput.value = JSON.stringify(freshCart);
      }
      
      // Show loading state
      const submitBtn = document.getElementById("submitOrderBtn");
      submitBtn.innerHTML = 'Processing...';
      submitBtn.disabled = true;
      
      // Form will submit normally to process_order.php
    });
  });

  // Payment method QR or instructions (demo)
  const paymentMethodSelect = document.getElementById("paymentmethod");
  const paymentDetailsDiv = document.getElementById("paymentDetails");
  paymentMethodSelect.addEventListener("change", function() {
    const val = this.value;
    if (val === "Gcash") paymentDetailsDiv.innerHTML = '<div class="payment-qr"><img src="gcash-qr.png" class="qr-image"><div class="small-note">Scan QR to pay via GCash</div></div>';
    else if (val === "PayMaya") paymentDetailsDiv.innerHTML = '<div class="payment-qr"><img src="paymaya-qr.png" class="qr-image"><div class="small-note">Scan QR to pay via PayMaya</div></div>';
    else paymentDetailsDiv.innerHTML = '';
  });

// ---------------- Payment method dynamic fields and validation ----------------
    const paymentSelect = document.getElementById("paymentmethod");
    const paymentDetails = document.getElementById("paymentDetails");

    // Example QR images (placeholder). Replace src with your real QR image URLs if available.
    const sampleQRs = {
      
    };

    function renderPaymentFields(method) {
      if (method === "Gcash") {
        paymentDetails.innerHTML = `
          <div class="form-group">
            <label class="required">GCash Account Name:</label>
            <input type="text" id="gcashName" name="gcashName" placeholder="Name on GCash account" required>
          </div>

          <div class="form-group">
            <label class="required">GCash Number:</label>
            <input type="tel" id="gcashNumber" name="gcashNumber" placeholder="09XXXXXXXXX or +639XXXXXXXXX" pattern="[0-9+\\-\\s()]{10,}" required>
          </div>

          <div class="form-group">
            <label class="required">GCash Amount (₱):</label>
            <input type="text" id="gcashAmount" name="gcashAmount" placeholder="e.g., 350.00" required>
          </div>

          <div class="form-group">
            <label>GCash Reference Number (optional):</label>
            <input type="text" id="gcashRef" name="gcashRef" placeholder="If you have a reference number">
          </div>

          <div class="form-group">
            <label class="required">Upload GCash Payment Screenshot:</label>
            <input type="file" id="gcashScreenshot" name="gcashScreenshot" accept="image/*" required>
            <div class="small-note">Upload a clear screenshot or photo of the payment receipt (JPG, PNG).</div>
          </div>

          <div class="payment-qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=Pay%20via%20GCash" class="qr-image" alt="GCash QR Code">
            <div class="small-note">Scan QR to pay via GCash</div>
          </div>

        `;
      } else if (method === "PayMaya") {
        paymentDetails.innerHTML = `
          <div class="form-group">
            <label class="required">PayMaya Account Name:</label>
            <input type="text" id="paymayaName" name="paymayaName" placeholder="Name on PayMaya account" required>
          </div>

          <div class="form-group">
            <label class="required">PayMaya Number:</label>
            <input type="tel" id="paymayaNumber" name="paymayaNumber" placeholder="09XXXXXXXXX or +639XXXXXXXXX" pattern="[0-9+\\-\\s()]{10,}" required>
          </div>

          <div class="form-group">
            <label class="required">PayMaya Amount (₱):</label>
            <input type="text" id="paymayaAmount" name="paymayaAmount" placeholder="e.g., 350.00" required>
          </div>

          <div class="form-group">
            <label>PayMaya Reference Number (optional):</label>
            <input type="text" id="paymayaRef" name="paymayaRef" placeholder="If you have a reference number">
          </div>

          <div class="form-group">
            <label class="required">Upload PayMaya Payment Screenshot:</label>
            <input type="file" id="paymayaScreenshot" name="paymayaScreenshot" accept="image/*" required>
            <div class="small-note">Upload a clear screenshot or photo of the payment receipt (JPG, PNG).</div>
          </div>

          <div class="payment-qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=Pay%20via%20PayMaya" class="qr-image" alt="PayMaya QR Code">
            <div class="small-note">Scan QR to pay via PayMaya</div>
          </div>

        `;
      } else if (method === "Paypal") {
        paymentDetails.innerHTML = `
          <div class="form-group">
            <label class="required">PayPal Email:</label>
            <input type="email" id="paypalEmail" name="paypalEmail" placeholder="your-paypal-email@example.com" required>
          </div>

          <div class="form-group">
            <label class="required">PayPal Account Name:</label>
            <input type="text" id="paypalName" name="paypalName" placeholder="Name on PayPal account" required>
          </div>

          <div class="form-group">
            <label class="required">PayPal Amount (₱):</label>
            <input type="text" id="paypalAmount" name="paypalAmount" placeholder="e.g., 350.00" required>
          </div>

          <div class="form-group">
            <label>PayPal Transaction ID (optional):</label>
            <input type="text" id="paypalTx" name="paypalTx" placeholder="Transaction/ID if available">
          </div>

          <div class="form-group">
            <label class="required">Upload PayPal Payment Screenshot:</label>
            <input type="file" id="paypalScreenshot" name="paypalScreenshot" accept="image/*" required>
            <div class="small-note">Upload a clear screenshot or photo of the payment receipt (JPG, PNG).</div>
          </div>

          <div class="payment-qr">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=Pay%20via%20PayPal" class="qr-image" alt="PayPal QR Code">
            <div class="small-note">Scan QR to pay via PayPal</div>
          </div>

        `;
      } else {
        // COD or default — remove payment-specific fields
        paymentDetails.innerHTML = '';
      }
    }

    // Initial render (in case a default exists)
    renderPaymentFields(paymentSelect.value);

    paymentSelect.addEventListener('change', () => {
      renderPaymentFields(paymentSelect.value);
    });

    // --------------- Form submission & validation enhancements ---------------
    // (Validation is now handled in the DOMContentLoaded handler above)

    // Real-time validation
    document.getElementById('customerPhone').addEventListener('input', function(e) {
      this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
    });

    // Enhance user experience with input focus
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.style.backgroundColor = '#fff7f7';
      });

      input.addEventListener('blur', function() {
        this.style.backgroundColor = '';
      });
    });

    // Function to show error modal
    function showErrorModal(message) {
      const modal = document.getElementById('errorModal');
      const messageElement = document.getElementById('errorMessage');
      messageElement.textContent = message;
      modal.style.display = 'block';

      // Close modal when clicking close button or overlay
      const closeBtn = modal.querySelector('.modal-close');
      const overlay = modal.querySelector('.modal-overlay');

      closeBtn.addEventListener('click', closeErrorModal);
      overlay.addEventListener('click', closeErrorModal);
    }

    // Function to close error modal
    function closeErrorModal() {
      const modal = document.getElementById('errorModal');
      modal.style.display = 'none';
    }

    // Close buttons for thank you / error modals
    document.querySelectorAll('.modal-close').forEach(btn => {
      btn.addEventListener('click', function() {
        const modal = this.closest('.modal');
        modal.style.display = 'none';
      });
    });

    // Success modal is already handled in DOMContentLoaded above

</script>
</main>
</body>
</html>
