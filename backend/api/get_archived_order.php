<?php
header('Content-Type: application/json');

$conn = mysqli_connect('localhost', 'root', '', 'restaurant_db');

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$archive_id = $_GET['id'] ?? 0;
$order_id = $_GET['order_id'] ?? 0;

if (!$archive_id && !$order_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
    exit;
}

// Get archived order details
$query = "SELECT * FROM archived_orders WHERE id = ? OR original_order_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $archive_id, $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// Get archived order items
$items_query = "SELECT * FROM archived_order_items WHERE archived_order_id = ?";
$items_stmt = mysqli_prepare($conn, $items_query);
mysqli_stmt_bind_param($items_stmt, "i", $order['id']);
mysqli_stmt_execute($items_stmt);
$items_result = mysqli_stmt_get_result($items_stmt);

$items = [];
while ($item = mysqli_fetch_assoc($items_result)) {
    $items[] = $item;
}

echo json_encode([
    'success' => true,
    'order' => $order,
    'items' => $items,
    'address' => $order['address'],
    'order_date' => $order['order_date']
]);

mysqli_close($conn);
?>