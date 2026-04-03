<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request data']);
    exit();
}

if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Name, email and password are required']);
    exit();
}

// Database connection
require_once __DIR__ . '/../config/Database.php';

// Check if connection exists
if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

// Check if email exists
$check_query = "SELECT id FROM users WHERE email = ?";
$check_stmt = mysqli_prepare($conn, $check_query);

if (!$check_stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Database prepare error: ' . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($check_stmt, "s", $data['email']);
mysqli_stmt_execute($check_stmt);
mysqli_stmt_store_result($check_stmt);

if (mysqli_stmt_num_rows($check_stmt) > 0) {
    mysqli_stmt_close($check_stmt);
    echo json_encode(['status' => 'error', 'message' => 'Email already registered']);
    exit();
}
mysqli_stmt_close($check_stmt);

// Hash password
$hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

// Insert user
$query = "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed: ' . mysqli_error($conn)]);
    exit();
}

$phone = $data['phone'] ?? '';
mysqli_stmt_bind_param($stmt, "ssss", $data['name'], $data['email'], $phone, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Registration successful! Please login.'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Registration failed: ' . mysqli_error($conn)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>