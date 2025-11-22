<?php
session_start();
$user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BloomArt - Handcrafted Floral Creations</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="main">
    <section id="home" class="hero">
      <div class="herocontent">
        <div class="herotext">
          <h1>Exquisite Handcrafted Floral Arrangements</h1>
          <p>Each bloom is carefully crafted by our artisans to bring beauty and elegance to your special moments. Experience flowers that never fade — only with BloomArt.</p>
          <a href="product.php" class="shopbtn">Shop Collection</a>
        </div>
        <div class="heroimage">
          <img src="PICTURES/Flower.jpg" alt="Floral arrangement">
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
      <h2>Why Choose BloomArt?</h2>
      <div class="features-grid">
        <div class="feature-card">
          <span class="feature-icon">✨</span>
          <h3>Handcrafted Quality</h3>
          <p>Each creation is meticulously crafted by skilled artisans using premium materials.</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">🌸</span>
          <h3>Long-lasting Beauty</h3>
          <p>Our flowers never fade or wilt, lasting years as a beautiful reminder of special moments.</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">🎁</span>
          <h3>Perfect for Any Occasion</h3>
          <p>Weddings, anniversaries, birthdays, or simply to brighten someone's day.</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">📦</span>
          <h3>Fast & Secure Delivery</h3>
          <p>Your order is carefully packaged and delivered safely to your doorstep.</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">💝</span>
          <h3>Personalization Available</h3>
          <p>Add custom messages, colors, and designs to make it truly unique.</p>
        </div>
        <div class="feature-card">
          <span class="feature-icon">⭐</span>
          <h3>Customer Favorite</h3>
          <p>Trusted by thousands of happy customers across the Philippines.</p>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script>
    // Sync login status with localStorage
    document.addEventListener('DOMContentLoaded', function() {
      <?php
        if ($user_id) {
          echo "localStorage.setItem('loggedIn', 'true');";
        } else {
          echo "localStorage.setItem('loggedIn', 'false');";
        }
      ?>
    });

    // Check for success parameter and show alert
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === '1') {
      alert("✅ Thank you for your order!");
      // Remove the success parameter from URL
      const newUrl = window.location.pathname;
      window.history.replaceState({}, document.title, newUrl);
    }
  </script>
</body>
</html>
