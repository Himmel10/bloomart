<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BloomArt - Contact Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="main">
    <section id="contact" class="contact-section">
      <div class="contact-container">
        <div class="contact-header">
          <h1>Get In Touch</h1>
          <p class="contact-subtitle">We'd love to hear from you! Reach out with any questions or special requests.</p>
        </div>

        <div class="contact-content">
          <form id="contactForm" class="contact-form">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" placeholder="Your name" required>
            </div>

            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
              <label for="subject">Subject</label>
              <input type="text" id="subject" placeholder="What is this about?" required>
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" placeholder="Tell us more..." rows="5" required></textarea>
            </div>

            <button type="submit" class="submit-btn">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
          </form>

          <div class="contact-info">
            <h3>Contact Information</h3>
            <div class="info-item">
              <span class="info-icon"><i class="fas fa-map-marker-alt"></i></span>
              <p>Cantilan, Surigao del Sur, Philippines</p>
            </div>
            <div class="info-item">
              <span class="info-icon"><i class="fas fa-envelope"></i></span>
              <p>hello@bloomart.com</p>
            </div>
            <div class="info-item">
              <span class="info-icon"><i class="fas fa-phone"></i></span>
              <p>+63 (02) 1234-5678</p>
            </div>
          </div>
        </div>

        <p id="formResponse" class="form-response"></p>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

  <!-- Success Modal -->
  <div id="successModal" class="message-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content-modern">
      <div class="modal-icon-container">
        <i class="fas fa-check-circle"></i>
      </div>
      <h2>Message Sent Successfully!</h2>
      <p id="modalMessage">Thank you for reaching out. We'll get back to you soon.</p>
      <div class="modal-divider"></div>
      <button id="closeModal" class="modal-close-btn">
        <i class="fas fa-check"></i> Got it!
      </button>
    </div>
  </div>

  <script>
    const contactForm = document.getElementById("contactForm");
    const formResponse = document.getElementById("formResponse");
    const successModal = document.getElementById("successModal");
    const closeModal = document.getElementById("closeModal");
    const modalMessage = document.getElementById("modalMessage");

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

    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const subject = document.getElementById("subject").value.trim();
      const message = document.getElementById("message").value.trim();

      if (!name || !email || !subject || !message) {
        formResponse.textContent = "Please fill in all fields.";
        formResponse.style.color = "red";
        return;
      }

      // Send message to backend
      const formData = new FormData();
      formData.append('name', name);
      formData.append('email', email);
      formData.append('subject', subject);
      formData.append('message', message);

      fetch('send_message.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        if (data === 'success') {
          modalMessage.innerHTML = `<strong>${name}</strong>, your message has been sent successfully!<br><br>We'll review your message and get back to you soon at <strong>${email}</strong>.`;
          successModal.classList.add("open");
          contactForm.reset();
          formResponse.textContent = "";
        } else if (data === 'invalid_email') {
          formResponse.textContent = "Please enter a valid email address.";
          formResponse.style.color = "red";
        } else {
          formResponse.textContent = "An error occurred. Please try again.";
          formResponse.style.color = "red";
        }
      })
      .catch(error => {
        console.error('Error:', error);
        formResponse.textContent = "An error occurred. Please try again.";
        formResponse.style.color = "red";
      });
    });

    closeModal.addEventListener("click", () => {
      successModal.classList.remove("open");
    });

    successModal.addEventListener("click", (e) => {
      if (e.target === successModal || e.target === successModal.querySelector('.modal-overlay')) {
        successModal.classList.remove("open");
      }
    });
  </script>
</body>
</html>