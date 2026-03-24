<?php
// ============================================================
// Chapter 2.7 - GET/POST routing
// Chapter 2.8 - Receive $_POST from order form
// Chapter 2.4 - Work with arrays (quantities[food_id])
// Chapter 2.5 - foreach loop to process cart items
// Chapter 4.2 - INSERT order + order_items
// Chapter 4.4 - UPDATE order status (staff action)
// Chapter 4.6 - Security: validate all inputs
// Chapter 3.1 - Write to log file after each operation
// ============================================================

session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/constants.php";
require_once __DIR__ . "/../middleware/AuthMiddleware.php";
require_once __DIR__ . "/../models/Order.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../utils/FileUpload.php";

// Chapter 5.2 - Must be logged in to place or manage orders
AuthMiddleware::requireLogin();

$order_model = new Order($conn);
$food_model  = new Food($conn);

// Chapter 2.7 - Read action from GET
$action = $_GET["action"] ?? "";

// ============================================================
// PLACE ORDER (Customer)
// Chapter 2.8 - Receive quantities array from $_POST
// Chapter 2.4 - Work with arrays: quantities[food_id] = qty
// Chapter 4.2 - INSERT into orders and order_items
// ============================================================
if ($action === "place" && $_SERVER["REQUEST_METHOD"] === "POST") {

    // Only customers can place orders
    AuthMiddleware::requireRole(ROLE_CUSTOMER);
    $current_user = AuthMiddleware::getCurrentUser();

    // Chapter 2.8 - Receive form data
    $address    = trim($_POST["address"]     ?? "");
    // Chapter 2.4 - quantities is an array: [food_id => quantity, ...]
    $quantities = $_POST["quantities"]       ?? [];

    // Chapter 2.2 - Validate
    $errors = [];

    if (empty($address)) {
        $errors[] = "Delivery address is required.";
    }

    // Chapter 1.7 - Manipulate Strings: check address length
    if (strlen($address) < 5) {
        $errors[] = "Please enter a complete delivery address.";
    }

    if (empty($quantities)) {
        $errors[] = "Please select at least one food item.";
    }

    // Build valid items array from the form
    // Chapter 2.4 - Work with forms and arrays
    $order_items = [];

    // Chapter 2.5 - foreach loop to process quantities
    foreach ($quantities as $food_id => $qty) {
        $qty     = (int)$qty;
        $food_id = (int)$food_id;

        // Chapter 2.1 - Conditional: skip if quantity is 0
        if ($qty <= 0) continue;

        // Chapter 4.3 - Retrieve food price from DB (never trust client price)
        $food = $food_model->getById($food_id);

        // Chapter 2.1 - Validate food exists and is available
        if (!$food || !$food["is_available"]) continue;

        $order_items[] = [
            "food_id"    => $food_id,
            "quantity"   => $qty,
            "unit_price" => (float)$food["price"], // Chapter 1.8 - cast to float
        ];
    }

    if (empty($order_items)) {
        $errors[] = "No valid food items selected.";
    }

    if (!empty($errors)) {
        $_SESSION["order_error"] = implode(" ", $errors);
        header("Location: /restaurant/frontend/pages/menu.php");
        exit();
    }

    // Chapter 4.2 - Create the order in the database
    $order_id = $order_model->create($current_user["id"], $address, $order_items);

    if ($order_id) {
        // Chapter 3.1 - Log the order
        FileUpload::writeLog("Order #$order_id placed by customer #{$current_user['id']}");
        $_SESSION["order_success"] = "Order #$order_id placed! We will start preparing your food shortly.";
        header("Location: /restaurant/frontend/pages/my-orders.php");
    } else {
        $_SESSION["order_error"] = "Failed to place order. Please try again.";
        header("Location: /restaurant/frontend/pages/menu.php");
    }
    exit();
}

// ============================================================
// UPDATE STATUS (Staff)
// Chapter 4.4 - UPDATE order status in database
// Chapter 2.1 - Validate new status is allowed
// ============================================================
if ($action === "update_status" && $_SERVER["REQUEST_METHOD"] === "POST") {

    // Only staff or admin can update status
    $current_user = AuthMiddleware::getCurrentUser();
    $role = $current_user["role"] ?? "";

    // Chapter 2.1 - Conditional: role check
    if ($role !== ROLE_STAFF && $role !== ROLE_ADMIN) {
        header("Location: /restaurant/frontend/pages/unauthorized.php");
        exit();
    }

    // Chapter 2.8 - Receive POST data
    $order_id   = (int)($_POST["order_id"]   ?? 0);
    $new_status = trim($_POST["new_status"] ?? "");

    // Chapter 2.2 - Validate
    if ($order_id <= 0 || empty($new_status)) {
        $_SESSION["staff_msg"] = "Invalid order or status.";
        header("Location: /restaurant/frontend/pages/staff-dashboard.php");
        exit();
    }

    // Chapter 4.4 - Update the status (model validates allowed values)
    $ok = $order_model->updateStatus($order_id, $new_status);

    if ($ok) {
        FileUpload::writeLog("Order #$order_id status → $new_status by staff #{$current_user['id']}");
        $_SESSION["staff_msg"] = "Order #$order_id marked as '$new_status'.";
    } else {
        $_SESSION["staff_msg"] = "Failed to update status. Invalid status value.";
    }

    // Chapter 1.9 - Role constant comparison to redirect correctly
    $redirect = ($role === ROLE_ADMIN)
        ? "/restaurant/frontend/pages/admin-dashboard.php"
        : "/restaurant/frontend/pages/staff-dashboard.php";

    header("Location: " . $redirect);
    exit();
}

// Fallback
header("Location: /restaurant/frontend/pages/login.php");
exit();
?>
