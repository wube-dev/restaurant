<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Order Archive";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/config/database.php';

// Use global connection
global $conn;

// Archive orders older than 3 months
if (isset($_POST['archive_old_orders'])) {
    $archive_query = "INSERT INTO archived_orders (original_order_id, user_id, address, order_date)
                      SELECT id, user_id, address, order_date 
                      FROM orders 
                      WHERE status = 'Delivered' 
                      AND order_date < DATE_SUB(NOW(), INTERVAL 3 MONTH)";
    
    if (mysqli_query($conn, $archive_query)) {
        $archived_count = mysqli_affected_rows($conn);
        
        // Copy order items
        $items_query = "INSERT INTO archived_order_items (archived_order_id, food_name, quantity, unit_price)
                        SELECT ao.id, f.name, oi.quantity, oi.unit_price
                        FROM archived_orders ao
                        JOIN orders o ON ao.original_order_id = o.id
                        JOIN order_items oi ON o.id = oi.order_id
                        JOIN food_items f ON oi.food_id = f.id
                        WHERE ao.archived_at IS NULL";
        
        mysqli_query($conn, $items_query);
        
        // Delete archived orders from active table
        $delete_query = "DELETE FROM orders 
                         WHERE status = 'Delivered' 
                         AND order_date < DATE_SUB(NOW(), INTERVAL 3 MONTH)";
        mysqli_query($conn, $delete_query);
        
        $message = "$archived_count orders archived successfully!";
        $messageType = "success";
    } else {
        $message = "Failed to archive orders: " . mysqli_error($conn);
        $messageType = "danger";
    }
}

// Get archived orders
$search = $_GET['search'] ?? '';
$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM archived_orders";
$count_query = "SELECT COUNT(*) as total FROM archived_orders";

if ($search) {
    $query .= " WHERE original_order_id LIKE '%$search%' OR address LIKE '%$search%'";
    $count_query .= " WHERE original_order_id LIKE '%$search%' OR address LIKE '%$search%'";
}

$query .= " ORDER BY archived_at DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $limit);
?>

<style>
.archive-container {
    padding: 20px 0;
}

.archive-btn {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    color: white;
    padding: 10px 25px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s;
}

.archive-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.stats-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    margin-bottom: 30px;
}

.stats-card i {
    font-size: 2rem;
    color: #ff6b35;
    margin-bottom: 10px;
}

.stats-card h2 {
    font-size: 2rem;
    font-weight: 800;
    color: white;
}

.search-bar {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 15px;
    margin-bottom: 25px;
}

.search-bar input {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 15px;
    border-radius: 25px;
    width: 300px;
}

.search-bar button {
    background: #ff6b35;
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    color: white;
    cursor: pointer;
}

.archive-table-container {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.archive-table {
    width: 100%;
    color: white;
    border-collapse: collapse;
}

.archive-table th {
    background: rgba(255, 107, 53, 0.15);
    padding: 12px;
    text-align: left;
    color: #ff6b35;
}

.archive-table td {
    padding: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.archive-table tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
    padding: 15px;
}

.pagination a {
    padding: 8px 15px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
}

.pagination a:hover, .pagination .active {
    background: #ff6b35;
    border-color: #ff6b35;
}

.empty-state {
    text-align: center;
    padding: 60px;
}

.view-details {
    color: #ff6b35;
    text-decoration: none;
    cursor: pointer;
}

.view-details:hover {
    text-decoration: underline;
}

.modal-content {
    background: #1a1a1f;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.modal-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<div class="archive-container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-archive"></i> Order Archive</h1>
            <p class="text-white-50">View and manage archived orders (older than 3 months)</p>
        </div>
        <form method="POST">
            <button type="submit" name="archive_old_orders" class="archive-btn" onclick="return confirm('Archive all delivered orders older than 3 months?')">
                <i class="fas fa-box-archive"></i> Archive Old Orders
            </button>
        </form>
    </div>
    
    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Stats -->
    <div class="stats-card">
        <i class="fas fa-archive"></i>
        <h2><?php echo $total_rows; ?></h2>
        <p>Archived Orders</p>
    </div>
    
    <!-- Search Bar -->
    <div class="search-bar">
        <form method="GET" class="d-flex gap-3 flex-wrap">
            <input type="text" name="search" placeholder="Search by Order ID or Address..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <?php if ($search): ?>
                <a href="admin-archive.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Archive Table -->
    <div class="archive-table-container">
        <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="empty-state">
                <i class="fas fa-archive fa-4x mb-3" style="color: rgba(255,255,255,0.3);"></i>
                <h4>No Archived Orders</h4>
                <p>Orders older than 3 months will appear here after archiving</p>
            </div>
        <?php else: ?>
            <table class="archive-table">
                <thead>
                    32
                        <th>Original Order #</th>
                        <th>Customer ID</th>
                        <th>Delivery Address</th>
                        <th>Order Date</th>
                        <th>Archived Date</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            32
                                <td>#<?php echo $row['original_order_id']; ?>32
                                <td><?php echo $row['user_id']; ?>32
                                <td><?php echo htmlspecialchars(substr($row['address'], 0, 50)); ?>...32
                                <td><?php echo date('M d, Y', strtotime($row['order_date'])); ?>32
                                <td><?php echo date('M d, Y', strtotime($row['archived_at'])); ?>32
                                <td>
                                    <a href="#" class="view-details" onclick="viewOrderDetails(<?php echo $row['id']; ?>, <?php echo $row['original_order_id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                               class="<?php echo $page == $i ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    Loading...
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function viewOrderDetails(archiveId, orderId) {
        const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
        const content = document.getElementById('orderDetailsContent');
        
        content.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading order details...</div>';
        modal.show();
        
        // Fetch order items from archive
        fetch(`/restaurant/backend/api/get_archived_order.php?id=${archiveId}&order_id=${orderId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let itemsHtml = '<h6>Order Items:</h6><table class="table table-dark"><thead><tr><th>Item</th><th>Quantity</th><th>Unit Price</th><th>Subtotal</th></tr></thead><tbody>';
                    let total = 0;
                    data.items.forEach(item => {
                        const subtotal = item.quantity * item.unit_price;
                        total += subtotal;
                        itemsHtml += `<tr>
                            <td>${item.food_name}</td>
                            <td>${item.quantity}</td>
                            <td>$${parseFloat(item.unit_price).toFixed(2)}</td>
                            <td>$${subtotal.toFixed(2)}</td>
                        </tr>`;
                    });
                    itemsHtml += `<tr class="table-active"><td colspan="3"><strong>Total</strong></td><td><strong>$${total.toFixed(2)}</strong></td></tr>`;
                    itemsHtml += '</tbody></table>';
                    itemsHtml += `<div class="mt-3"><strong>Delivery Address:</strong><br>${data.address}</div>`;
                    itemsHtml += `<div class="mt-2"><small class="text-muted">Order Date: ${data.order_date}</small></div>`;
                    
                    content.innerHTML = itemsHtml;
                } else {
                    content.innerHTML = '<div class="alert alert-danger">Failed to load order details</div>';
                }
            })
            .catch(error => {
                content.innerHTML = '<div class="alert alert-danger">Error loading order details</div>';
                console.error('Error:', error);
            });
    }
    </script>
    
    <?php include_once '../components/footer.php'; ?>