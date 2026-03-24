<?php
// ============================================================
// Constants - Central configuration values
// Chapter 1.9 - Constants: values that never change
// ============================================================

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_STAFF', 'staff');
define('ROLE_CUSTOMER', 'customer');

// Order Statuses
define('STATUS_PENDING', 'Pending');
define('STATUS_PREPARING', 'Preparing');
define('STATUS_READY', 'Ready');
define('STATUS_DELIVERED', 'Delivered');

// Session Keys
define('SESS_USER_ID', 'user_id');
define('SESS_USER_NAME', 'user_name');
define('SESS_USER_EMAIL', 'user_email');
define('SESS_USER_ROLE', 'role');

// Pagination
define('ITEMS_PER_PAGE', 10);

// File Upload
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Application Settings
define('APP_NAME', 'Restaurant Management System');
define('APP_VERSION', '1.0.0');
?>