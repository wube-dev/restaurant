<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only customers can view this page
if ($_SESSION['role'] !== 'customer') {
    header('Location: index.php');
    exit;
}

$page_title = "My Orders";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
$orderModel = new Order();

// Get customer orders
$orders = $orderModel->getByCustomer($_SESSION['user_id']);
?>

<style>
.orders-container {
    padding: 20px 0;
}

.order-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    margin-bottom: 20px;
    overflow: hidden;
    transition: all 0.3s;
}

.order-card:hover {
    transform: translateY(-3px);
    border-color: #ff6b35;
}

.order-header {
    background: rgba(255, 107, 53, 0.1);
    padding: 15px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.order-id {
    font-size: 1.1rem;
    font-weight: bold;
    color: #ff6b35;
}

.order-date {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
}

.status-badge {
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-pending {
    background: #f39c12;
    color: #000;
}

.status-preparing {
    background: #3498db;
    color: white;
}

.status-ready {
    background: #2ecc71;
    color: white;
}

.status-delivered {
    background: #95a5a6;
    color: white;
}

.order-body {
    padding: 20px;
}

.items-list {
    margin-bottom: 20px;
}

.item-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.item-name {
    font-weight: 500;
}

.item-quantity {
    color: rgba(255, 255, 255, 0.7);
}

.item-price {
    color: #ff6b35;
    font-weight: 500;
}

.order-total {
    text-align: right;
    padding-top: 15px;
    margin-top: 10px;
    border-top: 2px solid rgba(255, 107, 53, 0.3);
    font-size: 1.2rem;
}

.order-total strong {
    color: #ff6b35;
    font-size: 1.3rem;
}

.delivery-address {
    background: rgba(255, 255, 255, 0.03);
    padding: 12px;
    border-radius: 12px;
    margin-top: 15px;
}

.delivery-address i {
    color: #ff6b35;
    margin-right: 8px;
}

.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
}

.empty-orders i {
    font-size: 4rem;
    color: rgba(255, 107, 53, 0.5);
    margin-bottom: 20px;
}

.empty-orders h4 {
    color: white;
    margin-bottom: 10px;
}

.empty-orders p {
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 20px;
}

.btn-order-now {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 10px 30px;
    color: white;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-order-now:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
    color: white;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .item-row {
        flex-direction: column;
        gap: 5px;
    }
    
    .item-price {
        text-align: left;
    }
}
</style>

<div class="orders-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold">My Orders</h1>
            <p class="text-white-50">Track your order status in real-time</p>
        </div>
        <a href="menu.php" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> New Order
        </a>
    </div>
    
    <?php if (empty($orders)): ?>
        <div class="empty-orders">
            <i class="fas fa-shopping-cart"></i>
            <h4>No Orders Yet</h4>
            <p>You haven't placed any orders. Start ordering delicious food!</p>
            <a href="menu.php" class="btn-order-now">
                <i class="fas fa-utensils"></i> Browse Menu
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-id">Order #<?php echo $order['id']; ?></span>
                        <span class="order-date ms-3">
                            <i class="fas fa-calendar-alt"></i> 
                            <?php echo date('F d, Y - h:i A', strtotime($order['order_date'])); ?>
                        </span>
                    </div>
                    <div>
                        <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                            <i class="fas fa-<?php 
                                echo $order['status'] == 'Pending' ? 'clock' : 
                                    ($order['status'] == 'Preparing' ? 'cooking' : 
                                    ($order['status'] == 'Ready' ? 'check-circle' : 'truck')); 
                            ?>"></i>
                            <?php echo $order['status']; ?>
                        </span>
                    </div>
                </div>
                
                <div class="order-body">
                    <div class="items-list">
                        <div class="item-row" style="font-weight: bold; color: #ff6b35;">
                            <span>Item</span>
                            <span>Quantity</span>
                            <span>Price</span>
                            <span>Subtotal</span>
                        </div>
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="item-row">
                                <span class="item-name"><?php echo htmlspecialchars($item['food_name']); ?></span>
                                <span class="item-quantity">x<?php echo $item['quantity']; ?></span>
                                <span class="item-price">$<?php echo number_format($item['unit_price'], 2); ?></span>
                                <span class="item-price">$<?php echo number_format($item['quantity'] * $item['unit_price'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-total">
                        Total Amount: <strong>$<?php echo number_format($order['total'], 2); ?></strong>
                    </div>
                    
                    <div class="delivery-address">
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['address']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include_once '../components/footer.php'; ?>