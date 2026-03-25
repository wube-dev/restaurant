<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "All Orders";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
$orderModel = new Order();

// Get all orders
$orders = $orderModel->getAllOrders();

// Get order counts by status
$statusCounts = [
    'Pending' => 0,
    'Preparing' => 0,
    'Ready' => 0,
    'Delivered' => 0
];

foreach ($orders as $order) {
    $status = $order['status'];
    if (isset($statusCounts[$status])) {
        $statusCounts[$status]++;
    }
}

// Get active orders (not delivered)
$activeOrders = array_filter($orders, function($order) {
    return $order['status'] !== 'Delivered';
});
?>

<style>
.orders-container {
    padding: 20px 0;
}

/* Stats Cards */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #ff6b35;
}

.stat-card h2 {
    font-size: 2rem;
    font-weight: 800;
    margin: 10px 0;
}

.stat-card.pending h2 { color: #f39c12; }
.stat-card.preparing h2 { color: #3498db; }
.stat-card.ready h2 { color: #2ecc71; }
.stat-card.delivered h2 { color: #95a5a6; }

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Orders Table */
.orders-table-container {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.orders-table {
    width: 100%;
    color: white;
    border-collapse: collapse;
}

.orders-table th {
    background: rgba(255, 107, 53, 0.15);
    padding: 12px;
    text-align: left;
    color: #ff6b35;
    font-weight: 600;
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    vertical-align: top;
}

.orders-table tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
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

.items-list {
    font-size: 0.85rem;
    max-width: 200px;
}

.items-list span {
    display: inline-block;
    background: rgba(255, 255, 255, 0.1);
    padding: 2px 8px;
    border-radius: 15px;
    margin: 2px;
    font-size: 0.7rem;
}

.address-cell {
    max-width: 200px;
    word-break: break-word;
    font-size: 0.85rem;
}

.btn-view {
    background: rgba(255, 107, 53, 0.2);
    border: none;
    color: #ff6b35;
    padding: 5px 12px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.75rem;
    text-decoration: none;
    display: inline-block;
}

.btn-view:hover {
    background: #ff6b35;
    color: white;
}

.empty-state {
    text-align: center;
    padding: 60px;
}

@media (max-width: 768px) {
    .orders-table {
        font-size: 0.8rem;
    }
    
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .items-list {
        max-width: 150px;
    }
}
</style>

<div class="orders-container">
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="fas fa-clipboard-list"></i> All Orders</h1>
            <p class="text-white-50">Monitor and manage every customer order</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-card pending">
            <i class="fas fa-clock fa-2x"></i>
            <h2><?php echo $statusCounts['Pending']; ?></h2>
            <p>Pending</p>
        </div>
        <div class="stat-card preparing">
            <i class="fas fa-cooking fa-2x"></i>
            <h2><?php echo $statusCounts['Preparing']; ?></h2>
            <p>Preparing</p>
        </div>
        <div class="stat-card ready">
            <i class="fas fa-check-circle fa-2x"></i>
            <h2><?php echo $statusCounts['Ready']; ?></h2>
            <p>Ready</p>
        </div>
        <div class="stat-card delivered">
            <i class="fas fa-truck fa-2x"></i>
            <h2><?php echo $statusCounts['Delivered']; ?></h2>
            <p>Delivered</p>
        </div>
    </div>
    
    <!-- Active Orders Section -->
    <h3 class="mb-3">Active Orders (<?php echo count($activeOrders); ?>)</h3>
    
    <div class="orders-table-container">
        <?php if (empty($activeOrders)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h4>No Active Orders</h4>
                <p>All orders have been processed</p>
            </div>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    32
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <?php foreach ($activeOrders as $order): ?>
                            <tr>
                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td class="items-list">
                                    <?php 
                                    // Get items for this order
                                    $items_query = "SELECT oi.*, f.name as food_name 
                                                   FROM order_items oi 
                                                   JOIN food_items f ON oi.food_id = f.id 
                                                   WHERE oi.order_id = ?";
                                    $items_stmt = mysqli_prepare($conn, $items_query);
                                    mysqli_stmt_bind_param($items_stmt, "i", $order['id']);
                                    mysqli_stmt_execute($items_stmt);
                                    $items_result = mysqli_stmt_get_result($items_stmt);
                                    
                                    while ($item = mysqli_fetch_assoc($items_result)) {
                                        echo '<span>' . htmlspecialchars($item['food_name']) . ' x' . $item['quantity'] . '</span>';
                                    }
                                    mysqli_stmt_close($items_stmt);
                                    ?>
                                </td>
                                <td class="address-cell"><?php echo htmlspecialchars(substr($order['address'], 0, 60)); ?>...</td>
                                <td><?php echo date('M d H:i', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Delivered Orders Section -->
        <?php 
        $deliveredOrders = array_filter($orders, function($order) {
            return $order['status'] === 'Delivered';
        });
        ?>
        
        <?php if (!empty($deliveredOrders)): ?>
            <h3 class="mb-3 mt-4">Delivered Orders (<?php echo count($deliveredOrders); ?>)</h3>
            
            <div class="orders-table-container">
                <table class="orders-table">
                    <thead>
                        32
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Address</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <?php foreach ($deliveredOrders as $order): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td class="items-list">
                                        <?php 
                                        $items_query = "SELECT oi.*, f.name as food_name 
                                                       FROM order_items oi 
                                                       JOIN food_items f ON oi.food_id = f.id 
                                                       WHERE oi.order_id = ?";
                                        $items_stmt = mysqli_prepare($conn, $items_query);
                                        mysqli_stmt_bind_param($items_stmt, "i", $order['id']);
                                        mysqli_stmt_execute($items_stmt);
                                        $items_result = mysqli_stmt_get_result($items_stmt);
                                        
                                        while ($item = mysqli_fetch_assoc($items_result)) {
                                            echo '<span>' . htmlspecialchars($item['food_name']) . ' x' . $item['quantity'] . '</span>';
                                        }
                                        mysqli_stmt_close($items_stmt);
                                        ?>
                                    </td>
                                    <td class="address-cell"><?php echo htmlspecialchars(substr($order['address'], 0, 60)); ?>...</td>
                                    <td><?php echo date('M d H:i', strtotime($order['order_date'])); ?></td>
                                    <td>
                                        <span class="status-badge status-delivered">
                                            <i class="fas fa-check-circle"></i> Delivered
                                        </span>
                                    </td>
                                    <td>
                                        <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <?php include_once '../components/footer.php'; ?>