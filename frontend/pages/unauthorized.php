<?php
session_start();
require_once __DIR__ . "/../../backend/config/constants.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied — Restaurant System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-box" style="text-align:center;">
        <div style="font-size:3rem; margin-bottom:1rem;">🚫</div>
        <h2 style="color:#B71C1C; margin-bottom:0.5rem;">Access Denied</h2>
        <p style="color:#666; margin-bottom:1.5rem;">
            You do not have permission to access this page.
        </p>
        <?php
        // Chapter 2.1 - Conditional: show link based on role
        if (isset($_SESSION[SESS_USER_ROLE])) {
            $role = $_SESSION[SESS_USER_ROLE];
            if ($role === ROLE_ADMIN)    echo '<a href="admin-dashboard.php" class="btn btn-primary">Go to Dashboard</a>';
            if ($role === ROLE_STAFF)    echo '<a href="staff-dashboard.php" class="btn btn-primary">Go to Dashboard</a>';
            if ($role === ROLE_CUSTOMER) echo '<a href="menu.php" class="btn btn-primary">Go to Menu</a>';
        } else {
            echo '<a href="login.php" class="btn btn-primary">Go to Login</a>';
        }
        ?>
    </div>
</div>
</body>
</html>
