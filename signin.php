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
  <title>Sign In - BloomArt</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Sign In Form -->
  <div class="auth-page-container">
    <div class="auth-box">
      <h2>Welcome Back</h2>
      <p class="auth-subtitle">Sign in to your BloomArt account</p>
      
      <form id="signin-form">
        <div class="form-group">
          <input type="text" id="username" placeholder="Username" required />
        </div>
        <div class="form-group">
          <input type="password" id="password" placeholder="Password" required />
        </div>
        <button type="submit" class="auth-btn">Sign In</button>
      </form>

      <p class="auth-footer">
        Don't have an account? <a href="signup.php" class="auth-link">Create one</a>
      </p>
    </div>
  </div>

  <script>
    document.getElementById('signin-form').addEventListener('submit', (e) => {
      e.preventDefault();

      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();

      if (!username || !password) {
        alert('Please fill in all fields');
        return;
      }

      // Send login request
      fetch('login_process.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'username=' + encodeURIComponent(username) + '&password=' + encodeURIComponent(password)
      })
      .then(response => response.text())
      .then(data => {
        if (data === 'success') {
          localStorage.setItem('loggedIn', 'true');
          window.location.href = 'index.php';
        } else if (data === 'user_exists') {
          alert('Username already exists.');
        } else if (data === 'email_exists') {
          alert('Email already exists.');
        } else if (data === 'error') {
          alert('Invalid username or password.');
        } else {
          alert('Unexpected error: ' + data);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
      });
    });
  </script>
</body>
</html>
