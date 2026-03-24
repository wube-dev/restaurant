<?php
// Simple test for logout
session_start();

// Set some test session data
$_SESSION['test'] = 'test_value';
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test User';

echo "<h1>Before Logout</h1>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='api/logout.php' target='_blank'>Click to test logout API</a><br>";
echo "<a href='test_logout_check.php'>Check if session is cleared</a>";
?>