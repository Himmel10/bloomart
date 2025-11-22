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
    <section id="products" class="products">
      <h2 class="sectiontitle">Our Collection</h2>
      <p class="sectiondesc">Discover our unique handcrafted floral arrangements, each piece telling its own story of artistry and passion.</p>

      <div class="productgrid">
        <div class="productcard">
          <img src="PICTURES/Crochet Bouquet.jfif" alt="Crochet Bouquet">
          <h3>Crochet Bouquet</h3>
          <div class="stars">★★★★★</div>
          <p class="review-author">— Maria P.</p>
          <p>Handcrafted pastel crochet bouquet that never fades.</p>
          <div class="review-info">
            <span>💐 <strong>1,245 Sold</strong></span><br>
            <span>₱80.99</span>
            <button class="addbtn" data-id="1" data-name="Crochet Bouquet" data-price="80.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Sunflower.jfif" alt="Sunflower Symphony">
          <h3>Sunflower Symphony</h3>
          <div class="stars">★★★★★</div>
          <p class="review-author">— Ashley M.</p>
          <p>A cheerful arrangement of vibrant sunflowers.</p>
          <div class="review-info">
            <span>💐 <strong>9,245 Sold</strong></span><br>
            <span>₱42.99</span>
            <button class="addbtn" data-id="2" data-name="Sunflower Symphony" data-price="42.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Lavender Dreams.jfif" alt="Lavender Dreams">
          <h3>Lavender Dreams</h3>
          <div class="stars">★★★★★</div>
          <p class="review-author">— Jessica L.</p>
          <p>A soothing arrangement of lavender blooms is a perfect </p>
          <div class="review-info">
            <span>💐 <strong>11,245 Sold</strong></span><br>
            <span>₱46.99</span>
            <button class="addbtn" data-id="3" data-name="Lavender Dreams" data-price="46.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Passionate Green Pipe.jfif" alt="Passionate Green Pipe">
          <h3>Passionate Green Pipe</h3>
          <div class="stars">★★★☆☆</div>
          <p class="review-author">— Kimberly L.</p>
          <p>Decorative items made by shaping colorful pipe cleaners also called chenille stems.</p>
          <div class="review-info">
            <span>💐 <strong>1,245 Sold</strong></span><br>
            <span>₱40.99</span>
            <button class="addbtn" data-id="4" data-name="Passionate Green Pipe" data-price="40.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Easter Lily Flower Crochet.jfif" alt="Easter Lily Flower Crochet">
          <h3>Easter Lily Flower Crochet</h3>
          <div class="stars">★★★★☆</div>
          <p class="review-author">— John R.</p>
          <p>They are erect perennial plants with leafy stems and large, showy flowers.</p>
          <div class="review-info">
            <span>💐 <strong>1,467 Sold</strong></span><br>
            <span>₱34.99</span>
            <button class="addbtn" data-id="5" data-name="Easter Lily Flower Crochet" data-price="34.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Rose Bouquet.jfif" alt="Rose Bouquet">
          <h3>Rose Bouquet</h3>
          <div class="stars">★★★★★</div>
         <p class="review-author">— Jasmine R.</p>
          <p>Typically with thorny stems and pinnately compound, toothed leaves.</p>
          <div class="review-info">
            <span>💐 <strong>1,232 Sold</strong></span><br>
            <span>₱42.99</span>
            <button class="addbtn" data-id="6" data-name="Rose Bouquet" data-price="42.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Lovely Hand Crafted Bundle.jfif" alt="Lovely Hand Crafted Bundle">
          <h3>Lovely Hand Crafted Bundle</h3>
          <div class="stars">★★★★☆</div>
          <p class="review-author">— Leonard V.</p>
          <p>Beautiful flowers designed to convey a positive message.</p>
          <div class="review-info">
            <span>💐 <strong>1,654 Sold</strong></span><br>
            <span>₱62.99</span>
            <button class="addbtn" data-id="7" data-name="Lovely Hand Crafted Bundle" data-price="62.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Twisted Stick Tulip Flower.jfif" alt="Twisted Stick Tulip Flower">
          <h3>Twisted Stick Tulip Flower</h3>
          <div class="stars">★★★☆☆</div>
          <p class="review-author">— Claudine S.</p>
          <p>A long-lasting, handcrafted arrangement made from bendable chenille stems.</p>
          <div class="review-info">
            <span>💐 <strong>2,154 Sold</strong></span><br>
            <span>₱39.99</span>
            <button class="addbtn" data-id="8" data-name="Twisted Stick Tulip Flower" data-price="39.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Knitted Flower Bouquet.jfif" alt="Knitted Flower Bouquet">
          <h3>Knitted Flower Bouquet</h3>
          <div class="stars">★★★★★</div>
          <p class="review-author">— Stephanie F.</p>
          <p>This flower made from yarn, offering a durable and hypoallergenic alternative to real flowers.</p>
          <div class="review-info">
            <span>💐 <strong> 1,417 Sold</strong></span><br>
            <span>₱56.99</span>
            <button class="addbtn" data-id="9" data-name="Knitted Flower Bouquet" data-price="56.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Orchids.jfif" alt="Blush Peony Delight">
          <h3>Orchids Peony Delight</h3>
          <div class="stars">★★★★★</div>
           <p class="review-author">— Patrick G.</p>
          <p>Soft tones with handmade petals that create a luxurious floral touch.</p>
          <div class="review-info">
            <span>💐 <strong>2,214 Sold</strong></span><br>
            <span>₱59.99</span>
            <button class="addbtn" data-id="10" data-name="Blush Peony Delight" data-price="59.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Daisy.jpg" alt="Daisy Crochet Bloom">
          <h3>Daisy Crochet Bloom</h3>
          <div class="stars">★★★★☆</div>
           <p class="review-author">— Francis R.</p>
          <p>Charming daisy-inspired crochet blooms that brighten any day.</p>
          <div class="review-info">
            <span>💐 <strong>3,999 Sold</strong></span><br>
            <span>₱44.99</span>
            <button class="addbtn" data-id="11" data-name="Daisy Crochet Bloom" data-price="44.99">Add to Cart</button>
          </div>
        </div>

        <div class="productcard">
          <img src="PICTURES/Lily.jfif" alt="Crochet Kit - Lily Flower Bouquet Blanket">
          <h3>Crochet Kit - Lily Flower Bouquet Blanket</h3>
          <div class="stars">★★★★★</div>
           <p class="review-author">— Dianne Q.</p>
          <p>Beautiful and practical, this item can be used as both a shawl and a blanket.</p>
          <div class="review-info">
            <span>💐 <strong>1,549 Sold</strong></span><br>
            <span>₱64.99</span>
            <button class="addbtn" data-id="12" data-name="Violet Charm Arrangement" data-price="64.99">Add to Cart</button>
          </div>
        </div>
      </div>
    </section>
     <!-- Notification Popup for Cart Addition -->
     <div id="cartModal" class="modal-notification">
       <div class="notification-content">
         <div class="notification-icon">✓</div>
         <h3>Item Added to Cart!</h3>
         <p>Your item has been successfully added to the cart.</p>
         <button class="notification-close">&times;</button>
       </div>
     </div>
  </main>

  <!-- Cart Sidebar -->
  <div id="cartSidebar" class="cartsidebar">
    <div class="cartheader">
      <h2>Shopping Cart</h2>
      <button id="closeCart" class="closebtn">✖</button>
    </div>
    <div id="cartItems" class="cartitems"></div>
    <div class="cart-footer">
      <div class="cart-total">
        <strong>Subtotal:</strong>
        <span id="cartSubtotal">₱0.00</span>
      </div>
      <a href="order_form.php" class="checkoutbtn">Proceed to Checkout</a>
    </div>
  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script>
    // Check session status and sync with localStorage
    document.addEventListener('DOMContentLoaded', function() {
      <?php
        if ($user_id) {
          echo "localStorage.setItem('loggedIn', 'true');";
        } else {
          echo "localStorage.setItem('loggedIn', 'false');";
        }
      ?>
      
      // Logout handler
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

  <script src="script.js"></script>
</body>
</html>
