<?php
// Simple Logout - Clears session and redirects
session_start();

// Clear all session variables
$_SESSION = array();

// Delete session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to home page
header('Location: /restaurant/frontend/pages/index.php');
exit();
?>