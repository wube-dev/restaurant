<?php
// ============================================================
// Chapter 1.3 - PHP Basic Syntax (entry point of the backend)
// Chapter 1.5 - Write Comments
// Chapter 1.4 - Send Data to the Web Browser
// Chapter 2.7 - Use GET or POST to route requests
// ============================================================

// 1.5 - Single line comment: load all required files
require_once __DIR__ . "/config/database.php";     // DB connection
require_once __DIR__ . "/config/constants.php";    // All constants
require_once __DIR__ . "/config/cors.php";         // CORS headers
require_once __DIR__ . "/utils/Response.php";      // JSON response helper

/*
 * 1.5 - Multi-line comment:
 * This is the entry point of the backend.
 * All requests come here first via .htaccess rewrite.
 * We read the "action" from GET and route accordingly.
 */

// Chapter 1.6 - Variables
$request_method = $_SERVER["REQUEST_METHOD"];   // GET or POST
$request_uri    = $_SERVER["REQUEST_URI"];      // the URL path

// Chapter 2.7 - Read GET to determine which controller to call
$controller = $_GET["controller"] ?? "";
$action     = $_GET["action"]     ?? "";

// Chapter 2.1 - switch statement: route to the right controller
// Chapter 1.9 - each case name is a string constant we defined
switch ($controller) {

    case "auth":
        // Chapter 5 - Login, logout, register
        require_once __DIR__ . "/controllers/AuthController.php";
        break;

    case "food":
        // Chapter 4 - Admin CRUD for food items
        // Chapter 3 - File upload for food images
        require_once __DIR__ . "/controllers/FoodController.php";
        break;

    case "order":
        // Chapter 4 - Place orders, update status, archive
        // Chapter 3 - Write to log file
        require_once __DIR__ . "/controllers/OrderController.php";
        break;

    default:
        // Chapter 1.4 - Send data to the browser (JSON response)
        Response::error("Invalid controller: " . htmlspecialchars($controller), 404);
        break;
}
?>
