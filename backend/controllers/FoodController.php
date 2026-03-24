<?php
// ============================================================
// Chapter 2.7 - Use GET or POST (action via GET param)
// Chapter 2.8 - Receive Data from a Form ($_POST)
// Chapter 3.4 - Upload Files ($_FILES)
// Chapter 3.5 - Delete Files (when food deleted)
// Chapter 4.2 - INSERT food item
// Chapter 4.4 - UPDATE food item
// Chapter 4.5 - DELETE food item
// Chapter 4.6 - Prepared statements + input validation
// ============================================================

session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/constants.php";
require_once __DIR__ . "/../middleware/AuthMiddleware.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../utils/FileUpload.php";

// Chapter 5.2 - Only admin can manage food items
AuthMiddleware::requireRole(ROLE_ADMIN);

$food_model = new Food($conn);

// Chapter 2.7 - Read action from GET parameter
$action = $_GET["action"] ?? "";

// ============================================================
// CREATE - Add a new food item
// Chapter 2.8 - Receive $_POST data from the add form
// Chapter 3.4 - Handle $_FILES image upload
// Chapter 4.2 - INSERT into food_items table
// ============================================================
if ($action === "create" && $_SERVER["REQUEST_METHOD"] === "POST") {

    // Chapter 2.8 - Read form fields from $_POST
    $name        = trim($_POST["name"]        ?? "");
    $description = trim($_POST["description"] ?? "");
    $price       = (float)($_POST["price"]    ?? 0);

    // Chapter 2.2 - Validate inputs
    $errors = [];
    if (empty($name))   $errors[] = "Food name is required.";
    if ($price <= 0)    $errors[] = "Price must be greater than 0.";

    if (empty($errors)) {

        // Chapter 3.4 - Handle uploaded image file
        $upload_result = FileUpload::uploadFoodImage("food_image");
        $image_filename = null;

        // Chapter 2.1 - Conditional: was image uploaded?
        if ($upload_result && isset($upload_result["filename"])) {
            $image_filename = $upload_result["filename"];
        } elseif ($upload_result && isset($upload_result["error"])) {
            // Upload failed - log the error but continue without image
            FileUpload::writeLog("Image upload failed: " . $upload_result["error"]);
        }

        // Chapter 4.2 - INSERT new food item into database
        $new_id = $food_model->create($name, $description, $price, $image_filename);

        if ($new_id) {
            // Chapter 3.1 - Write to log file
            FileUpload::writeLog("Food item created: #$new_id '$name' by admin");
            $_SESSION["food_msg"]  = "Food item '$name' added successfully.";
            $_SESSION["food_type"] = "success";
        } else {
            $_SESSION["food_msg"]  = "Failed to add food item. Please try again.";
            $_SESSION["food_type"] = "danger";
        }
    } else {
        $_SESSION["food_msg"]  = implode(" ", $errors);
        $_SESSION["food_type"] = "danger";
    }

    header("Location: /restaurant/frontend/pages/admin-food.php");
    exit();
}

// ============================================================
// UPDATE - Edit an existing food item
// Chapter 4.4 - Modify existing data (UPDATE query)
// ============================================================
if ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST") {

    // Chapter 2.8 - Receive $_POST data
    $food_id     = (int)($_POST["food_id"]     ?? 0);
    $name        = trim($_POST["name"]        ?? "");
    $description = trim($_POST["description"] ?? "");
    $price       = (float)($_POST["price"]    ?? 0);
    $is_available= isset($_POST["is_available"]) ? 1 : 0;

    // Chapter 2.2 - Validate
    if (empty($name) || $price <= 0 || $food_id <= 0) {
        $_SESSION["food_msg"]  = "Invalid input. Please check all fields.";
        $_SESSION["food_type"] = "danger";
        header("Location: /restaurant/frontend/pages/admin-food.php");
        exit();
    }

    // Get existing food to keep old image if no new one uploaded
    $existing = $food_model->getById($food_id);
    $image_filename = $existing["image"];

    // Chapter 3.4 - Handle new image upload (if provided)
    $upload_result = FileUpload::uploadFoodImage("food_image");
    if ($upload_result && isset($upload_result["filename"])) {
        // Chapter 3.5 - Delete the OLD image file before saving new one
        if ($existing["image"]) {
            FileUpload::deleteImage($existing["image"]);
        }
        $image_filename = $upload_result["filename"];
    }

    // Chapter 4.4 - UPDATE the record
    $ok = $food_model->update($food_id, $name, $description, $price, $image_filename, $is_available);

    if ($ok) {
        FileUpload::writeLog("Food item updated: #$food_id '$name'");
        $_SESSION["food_msg"]  = "Food item updated successfully.";
        $_SESSION["food_type"] = "success";
    } else {
        $_SESSION["food_msg"]  = "Update failed. Please try again.";
        $_SESSION["food_type"] = "danger";
    }

    header("Location: /restaurant/frontend/pages/admin-food.php");
    exit();
}

// ============================================================
// DELETE - Remove a food item
// Chapter 4.5 - Remove existing data
// Chapter 3.5 - Delete associated image file
// ============================================================
if ($action === "delete" && $_SERVER["REQUEST_METHOD"] === "POST") {

    $food_id = (int)($_POST["food_id"] ?? 0);

    if ($food_id <= 0) {
        $_SESSION["food_msg"]  = "Invalid food ID.";
        $_SESSION["food_type"] = "danger";
        header("Location: /restaurant/frontend/pages/admin-food.php");
        exit();
    }

    // Chapter 4.5 - delete() also removes the image file (Chapter 3.5)
    $ok = $food_model->delete($food_id);

    if ($ok) {
        FileUpload::writeLog("Food item deleted: #$food_id");
        $_SESSION["food_msg"]  = "Food item deleted successfully.";
        $_SESSION["food_type"] = "success";
    } else {
        $_SESSION["food_msg"]  = "Delete failed.";
        $_SESSION["food_type"] = "danger";
    }

    header("Location: /restaurant/frontend/pages/admin-food.php");
    exit();
}

// ============================================================
// TOGGLE - Show/hide a food item
// Chapter 4.4 - Modify existing data (UPDATE is_available)
// ============================================================
if ($action === "toggle" && $_SERVER["REQUEST_METHOD"] === "POST") {

    $food_id = (int)($_POST["food_id"] ?? 0);
    $status  = (int)($_POST["status"]  ?? 0);

    $food_model->toggleAvailability($food_id, $status);

    $label = ($status === 1) ? "shown" : "hidden";
    $_SESSION["food_msg"]  = "Food item $label on the menu.";
    $_SESSION["food_type"] = "success";

    header("Location: /restaurant/frontend/pages/admin-food.php");
    exit();
}

// Fallback
header("Location: /restaurant/frontend/pages/admin-food.php");
exit();
?>
