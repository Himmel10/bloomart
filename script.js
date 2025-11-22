// --- Simple Cart System ---
// Cart now stores quantity: { name: "Product Name", price: 80.99, quantity: 1 }
let cart = [];

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  const cartBtn = document.getElementById("cartBtn");
  const cartSidebar = document.getElementById("cartSidebar");
  const closeCart = document.getElementById("closeCart");
  const addBtns = document.querySelectorAll(".addbtn");
  const cartItems = document.getElementById("cartItems");
  const cartCount = document.getElementById("cartCount");
  const cartSubtotal = document.getElementById("cartSubtotal");
  const checkoutBtn = document.querySelector(".checkoutbtn");

  // Open/close cart using class toggle for transform animation
  if (cartBtn) {
    cartBtn.addEventListener("click", (e) => {
      e.preventDefault();
      cartSidebar.classList.toggle("open");
    });
  }

  if (closeCart) {
    closeCart.addEventListener("click", () => {
      cartSidebar.classList.remove("open");
    });
  }

  // Close cart when clicking outside of it
  document.addEventListener("click", (e) => {
    if (cartSidebar && !cartSidebar.contains(e.target) && e.target !== cartBtn && !cartBtn.contains(e.target)) {
      cartSidebar.classList.remove("open");
    }
  });

  // --- Show Add to Cart Notification Modal ---
  function showAddToCartNotification() {
    const modal = document.getElementById('cartModal');
    if (!modal) {
      return;
    }
    
    // Show modal
    modal.classList.add('show');
    
    // Auto-hide after 3 seconds
    setTimeout(() => {
      modal.classList.remove('show');
    }, 3000);
  }

  // --- Close notification on button click ---
  const notificationClose = document.querySelector('.notification-close');
  if (notificationClose) {
    notificationClose.addEventListener('click', (e) => {
      e.stopPropagation();
      document.getElementById('cartModal').classList.remove('show');
    });
  }

  // Prevent modal from closing when clicking inside it
  const cartModal = document.getElementById('cartModal');
  if (cartModal) {
    cartModal.addEventListener('click', (e) => {
      e.stopPropagation();
    });
  }

  // --- Add to Cart Logic (Handles Incrementing Quantity) ---
  addBtns.forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      
      // Check if user is logged in
      const loggedInFlag = localStorage.getItem('loggedIn');
      
      if (loggedInFlag !== 'true') {
        alert('Please sign in first to add items to your cart');
        window.location.href = 'signin.php';
        return;
      }
      
      const name = btn.dataset.name;
      const price = parseFloat(btn.dataset.price);

      // Check if item already exists in the cart
      const existingItem = cart.find(item => item.name === name);

      if (existingItem) {
        // If it exists, just increment the quantity
        existingItem.quantity += 1;
      } else {
        // If it's a new item, add it with quantity 1
        cart.push({ name, price, quantity: 1 });
      }

      updateCart();

      // Show success notification modal
      showAddToCartNotification();

      // Show success feedback on button
      const originalText = btn.textContent;
      btn.textContent = "✓ Added!";
      btn.style.backgroundColor = "#2ecc71";
      
      setTimeout(() => {
        btn.textContent = originalText;
        btn.style.backgroundColor = "";
      }, 1500);

      // Auto-open the cart sidebar
      if (cartSidebar) {
        cartSidebar.classList.add("open");
      }
    });
  });

  // --- Function to remove an item from the cart (DELETE) ---
  function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
  }

  // --- Function to update an item's quantity (UPDATE) ---
  function updateQuantity(index, newQuantity) {
    // Ensure quantity is a positive integer
    newQuantity = Math.max(1, parseInt(newQuantity) || 1); 
    
    if (cart[index]) {
      cart[index].quantity = newQuantity;
      updateCart();
    }
  }

  // --- Update Cart Display and Totals ---
  function updateCart() {
    cartItems.innerHTML = "";
    let total = 0;
    let totalItems = 0;

    if (cart.length === 0) {
      cartItems.innerHTML = `<p id="emptyCart" class="emptycart">Your cart is empty</p>`;
    } else {
      cart.forEach((item, index) => {
        // Calculate item subtotal
        const itemSubtotal = item.price * item.quantity;
        total += itemSubtotal;
        totalItems += item.quantity;

        // Create the cart item display element
        const div = document.createElement("div");
        div.classList.add("cart-item");
        div.innerHTML = `
          <div class="item-details">
            <strong>${item.name}</strong>
            <span>₱${item.price.toFixed(2)} x ${item.quantity} = ₱${itemSubtotal.toFixed(2)}</span>
          </div>
          <div class="item-quantity">
            <input type="number" 
                   value="${item.quantity}" 
                   min="1" 
                   data-index="${index}" 
                   class="quantity-input"
                   aria-label="Quantity for ${item.name}">
          </div>
          <button class="delete-btn" data-index="${index}" aria-label="Remove ${item.name} from cart">✖</button>
        `;
        cartItems.appendChild(div);
      });

      // Add event listeners for delete buttons
      document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", (e) => {
          e.stopPropagation();
          const index = e.target.dataset.index;
          removeItem(index);
        });
      });

      // Add event listeners for quantity inputs
      document.querySelectorAll(".quantity-input").forEach(input => {
        input.addEventListener("change", (e) => {
          const index = e.target.dataset.index;
          const newQuantity = e.target.value;
          updateQuantity(index, newQuantity);
        });
      });
    }

    // Update overall cart badges and totals
    if (cartCount) cartCount.textContent = totalItems;
    if (cartSubtotal) cartSubtotal.textContent = `₱${total.toFixed(2)}`;
  }

  // --- Store cart to localStorage when checking out ---
  if (checkoutBtn) {
    checkoutBtn.addEventListener("click", (e) => {
      const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

      if (totalItems === 0) {
        e.preventDefault();
        alert("Your cart is empty!");
        return;
      }
      
      // Store the cart with quantities for the checkout page to use
      const cartJSON = JSON.stringify(cart);
      localStorage.setItem("bloomart_cart", cartJSON);
      
      // Navigate to order form
      window.location.href = "order_form.php";
    });
  }

  // Initial call to ensure the cart display is correct on load
  updateCart();
});

// --- Social Media Sharing Functions ---
function shareOnFacebook() {
  const url = encodeURIComponent(window.location.href);
  const title = encodeURIComponent("BloomArt - Handcrafted Floral Creations");
  const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${title}`;
  window.open(shareUrl, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
  const url = encodeURIComponent(window.location.href);
  const text = encodeURIComponent("Check out BloomArt - Handcrafted Floral Creations! #BloomArt #HandcraftedFlowers");
  const shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
  window.open(shareUrl, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
  const url = encodeURIComponent(window.location.href);
  const text = encodeURIComponent("Check out BloomArt - Handcrafted Floral Creations! #BloomArt #HandcraftedFlowers");
  const shareUrl = `https://wa.me/?text=${text}%20${url}`;
  window.open(shareUrl, '_blank');
}

function shareOnLinkedIn() {
  const url = encodeURIComponent(window.location.href);
  const title = encodeURIComponent("BloomArt - Handcrafted Floral Creations");
  const summary = encodeURIComponent("Discover unique handcrafted floral arrangements at BloomArt.");
  const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}&title=${title}&summary=${summary}`;
  window.open(shareUrl, '_blank', 'width=600,height=400');
}

