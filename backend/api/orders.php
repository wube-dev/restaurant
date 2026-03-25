<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['status' => 'error', 'message' => 'Please login to place order']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['address']) || empty($data['items'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order data']);
    exit;
}

$payment_method = $data['payment_method'] ?? 'COD';
$phone = $data['phone'] ?? null;

require_once __DIR__ . '/../models/Order.php';
$orderModel = new Order();

$result = $orderModel->create($_SESSION['user_id'], $data['address'], $data['items'], $payment_method, $phone);

echo json_encode($result);
?>