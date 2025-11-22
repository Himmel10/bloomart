<?php
session_start();
// Unset all session variables
$_SESSION = array();
// Destroy the session
session_destroy();
// Remove user_id cookie
setcookie('user_id', '', time() - 3600, '/');
// Redirect to login page
header('Location: index.php');
exit();
