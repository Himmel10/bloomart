<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - BloomArt</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="main">
    <!-- Hero Section -->
    <section class="about-hero">
      <div class="about-hero-content">
        <h1>About BloomArt</h1>
        <p>Handcrafted flowers that never fade — made with love, artistry, and passion</p>
      </div>
    </section>

    <!-- Story Section -->
    <section id="about" class="about-modern">
      <div class="about-container">
        <div class="about-grid">
          <div class="about-image">
            <img src="PICTURES/kyla crafts.jpg" alt="Crafting with care">
          </div>
          <div class="about-text">
            <h2>Our Story</h2>
            <p>The story of <strong>BloomArt</strong> is a blend of tradition and imagination. Each petal is shaped with care and intention, turning ordinary materials into extraordinary keepsakes.</p>
            <p>At <strong>BloomArt</strong>, every creation is made from the heart. From delicate crochet blooms to vibrant handcrafted designs, our work reflects artistry, passion, and timeless beauty.</p>
            <p>We believe flowers shouldn't fade — they should last as a memory of love, celebration, and creativity.</p>
            <p class="founder-signature">— Kyla Jaranilla, Founder</p>
            <a href="index.php" class="back-link">← Back to Home</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Values Section -->
    <section class="about-values">
      <h2>Our Values</h2>
      <div class="values-grid">
        <div class="value-card">
          <span class="value-icon">🎨</span>
          <h3>Artistry</h3>
          <p>Every piece is a work of art, crafted with meticulous attention to detail.</p>
        </div>
        <div class="value-card">
          <span class="value-icon">💝</span>
          <h3>Passion</h3>
          <p>We pour our hearts into every creation, making it special and meaningful.</p>
        </div>
        <div class="value-card">
          <span class="value-icon">✨</span>
          <h3>Quality</h3>
          <p>Premium materials and expert craftsmanship ensure lasting beauty.</p>
        </div>
        <div class="value-card">
          <span class="value-icon">🌍</span>
          <h3>Sustainability</h3>
          <p>Eco-friendly practices and sustainable materials in every creation.</p>
        </div>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    // Logout handler
    document.addEventListener('DOMContentLoaded', function() {
      const logoutBtn = document.getElementById('logout');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
          e.preventDefault();
          logoutBtn.classList.add('clicked');
          setTimeout(() => {
            localStorage.removeItem('loggedIn');
            window.location.href = 'logout.php';
          }, 300);
        });
      }
    });
  </script>
</body>
</html>
