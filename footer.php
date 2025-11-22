<?php
// footer.php - Unified footer for all pages
?>
<link rel="stylesheet" href="style.css">
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <h3>BloomArt</h3>
      <p>Handcrafted floral creations made with love and artistry.</p>
    </div>
    <div class="footer-section">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="product.php">Products</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div class="footer-section">
      <h4>Follow Us</h4>
      <div class="social-links">
        <a href="#" class="social-icon">f</a>
        <a href="#" class="social-icon">🐦</a>
        <a href="#" class="social-icon">📷</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 BloomArt. All rights reserved.</p>
  </div>
</footer>

<!-- Cart Sidebar (present on all pages) -->
<div id="cartSidebar" class="cartsidebar">
  <div class="cartheader">
    <h2>Your Cart</h2>
    <button id="closeCart" class="closebtn">✖</button>
  </div>
  <div id="cartItems" class="cartitems">
  </div>
  <div class="cartfooter">
    <div class="subtotal">
      <span>Subtotal:</span>
      <span id="cartSubtotal">₱0.00</span>
    </div>
    <button id="checkoutBtn" class="checkoutbtn">Checkout</button>
  </div>
</div>

<!-- Load cart script on all pages -->
<script src="script.js"></script>
