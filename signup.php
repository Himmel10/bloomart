<?php
session_start();

// Check if user is already logged in
$user_id = (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) ? $_SESSION['user_id'] : (isset($_COOKIE['user_id']) && is_numeric($_COOKIE['user_id']) ? $_COOKIE['user_id'] : null);

if ($user_id) {
  header('Location: index.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up - BloomArt</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Sign Up Form -->
  <div class="auth-page-container">
    <div class="auth-box">
      <h2>Create Account</h2>
      <p class="auth-subtitle">Join BloomArt community today</p>
      
      <form id="signup-form">
        <div class="form-group">
          <input type="text" id="new-username" placeholder="Choose a username" required />
        </div>
        <div class="form-group">
          <input type="email" id="new-email" placeholder="Email address" required />
        </div>
        <div class="form-group">
          <input type="password" id="new-password" placeholder="Create a password" required />
        </div>
        <div class="form-group">
          <input type="password" id="confirm-password" placeholder="Confirm password" required />
        </div>
        <button type="submit" class="auth-btn">Create Account</button>
      </form>

      <p class="auth-footer">
        Already have an account? <a href="signin.php" class="auth-link">Sign in</a>
      </p>
    </div>
  </div>

  <script>
    document.getElementById('signup-form').addEventListener('submit', (e) => {
      e.preventDefault();

      const username = document.getElementById('new-username').value.trim();
      const email = document.getElementById('new-email').value.trim();
      const password = document.getElementById('new-password').value.trim();
      const confirmPassword = document.getElementById('confirm-password').value.trim();

      // Validation
      if (!username || !email || !password || !confirmPassword) {
        alert('Please fill in all fields');
        return;
      }

      if (password.length < 6) {
        alert('Password must be at least 6 characters long');
        return;
      }

      if (password !== confirmPassword) {
        alert('Passwords do not match');
        return;
      }

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        alert('Please enter a valid email address');
        return;
      }

      // Send signup request
      fetch('login_process.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=signup&username=' + encodeURIComponent(username) + '&email=' + encodeURIComponent(email) + '&password=' + encodeURIComponent(password)
      })
      .then(response => response.text())
      .then(data => {
        console.log('Response from server:', data);
        if (data === 'success') {
          alert('Account created successfully! Redirecting to sign in...');
          window.location.href = 'signin.php';
        } else if (data === 'user_exists') {
          alert('Username already exists. Please choose another one.');
        } else if (data === 'email_exists') {
          alert('Email already registered. Please sign in instead.');
        } else {
          console.error('Unexpected response:', data);
          alert('An error occurred: ' + data);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Network error: ' + error.message);
      });
    });
  </script>
</body>
</html>
