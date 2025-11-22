<?php
// header.php - Simple unified header for BloomArt
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style.css">

<nav class="navbar">
  <div class="logo">BloomArt</div>
  
  <!-- Navigation Links (Hidden on Mobile) -->
  <ul class="navlinks nav-center" id="navMenu">
    <li><a href="index.php" class="navitem <?php echo (strpos($_SERVER['PHP_SELF'], 'index') !== false) ? 'active' : ''; ?>">Home</a></li>
    <li><a href="product.php" class="navitem <?php echo (strpos($_SERVER['PHP_SELF'], 'product') !== false) ? 'active' : ''; ?>">Products</a></li>
    <li><a href="about.php" class="navitem <?php echo (strpos($_SERVER['PHP_SELF'], 'about') !== false) ? 'active' : ''; ?>">About</a></li>
    <li><a href="contact.php" class="navitem <?php echo (strpos($_SERVER['PHP_SELF'], 'contact') !== false) ? 'active' : ''; ?>">Contact</a></li>
  </ul>

  <!-- Right Navigation (Cart, Profile, Auth) -->
  <div class="nav-right" id="navRight">
    <?php
      $current = $_SERVER['PHP_SELF'];
      echo '<button id="cartBtn"><i class="fas fa-shopping-cart"></i> <span class="cart-label">Cart</span> <span id="cartCount" class="cartcount">0</span></button>';
      
      if ($user_id) {
        // User is logged in - show Profile and Logout
        echo '
        <div class="profile-menu">
          <button id="profileBtn" class="profile-icon">
            <div class="profile-avatar">
              <i class="fas fa-user"></i>
            </div>
            <span class="profile-label">Profile</span>
          </button>
          <div id="profileDropdown" class="profile-dropdown">
            <div class="dropdown-header">
              <div class="dropdown-avatar">
                <i class="fas fa-user"></i>
              </div>
              <div class="dropdown-text">
                <p class="dropdown-welcome">My Account</p>
                <p class="dropdown-subtitle">Manage your orders</p>
              </div>
            </div>
            <div class="dropdown-divider"></div>
            <a href="profile.php" class="dropdown-item">
              <i class="fas fa-box"></i> My Orders
            </a>
            <a href="logout.php" class="dropdown-item logout-item">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          </div>
        </div>';
      } else {
        // User is not logged in - show Sign In and Sign Up buttons
        echo '
        <div class="auth-buttons">
          <a href="signin.php" class="btn-signin"><i class="fas fa-sign-in-alt"></i> <span class="btn-label">Sign In</span></a>
          <a href="signup.php" class="btn-signup"><i class="fas fa-user-plus"></i> <span class="btn-label">Sign Up</span></a>
        </div>';
      }
    ?>
  </div>

  <!-- Hamburger Menu Icon for Mobile (Top Right) -->
  <button id="hamburgerBtn" class="hamburger-btn">
    <span></span>
    <span></span>
    <span></span>
  </button>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Hamburger Menu Toggle
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const navMenu = document.getElementById('navMenu');
  const navRight = document.getElementById('navRight');
  
  if (hamburgerBtn && navMenu) {
    hamburgerBtn.addEventListener('click', function() {
      navMenu.classList.toggle('active');
      hamburgerBtn.classList.toggle('active');
    });

    // Close menu when a link is clicked
    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach(link => {
      link.addEventListener('click', function() {
        navMenu.classList.remove('active');
        hamburgerBtn.classList.remove('active');
      });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
      if (!navMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
        navMenu.classList.remove('active');
        hamburgerBtn.classList.remove('active');
      }
    });
  }

  // Profile Dropdown
  var profileBtn = document.getElementById('profileBtn');
  var profileDropdown = document.getElementById('profileDropdown');
  if (profileBtn && profileDropdown) {
    profileBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      profileDropdown.style.display = (profileDropdown.style.display === 'block') ? 'none' : 'block';
    });
    document.addEventListener('click', function(e) {
      if (!profileDropdown.contains(e.target) && e.target !== profileBtn && !profileBtn.contains(e.target)) {
        profileDropdown.style.display = 'none';
      }
    });
  }
});
</script>
