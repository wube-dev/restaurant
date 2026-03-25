<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$page_title = "Monthly Reports";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Order.php';
require_once __DIR__ . '/../../backend/config/database.php';

$orderModel = new Order();

// Get current month and year
$current_month = date('m');
$current_year = date('Y');
$selected_month = $_GET['month'] ?? $current_month;
$selected_year = $_GET['year'] ?? $current_year;

// Get report data using direct database connection
function getMonthlyReport($month, $year) {
    global $conn;
    
    // Get orders for the selected month
    $query = "SELECT o.*, u.name as customer_name, 
              (SELECT SUM(quantity * unit_price) FROM order_items WHERE order_id = o.id) as total
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE MONTH(o.order_date) = ? AND YEAR(o.order_date) = ?
              ORDER BY o.order_date DESC";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $month, $year);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $orders = [];
    $total_revenue = 0;
    $total_orders = 0;
    $food_sales = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $total_orders++;
        $total_revenue += $row['total'];
        
        // Get items for each order
        $items_query = "SELECT oi.*, f.name as food_name 
                       FROM order_items oi 
                       JOIN food_items f ON oi.food_id = f.id 
                       WHERE oi.order_id = ?";
        $items_stmt = mysqli_prepare($conn, $items_query);
        mysqli_stmt_bind_param($items_stmt, "i", $row['id']);
        mysqli_stmt_execute($items_stmt);
        $items_result = mysqli_stmt_get_result($items_stmt);
        
        $items = [];
        while ($item = mysqli_fetch_assoc($items_result)) {
            $items[] = $item;
            // Count food sales
            if (!isset($food_sales[$item['food_name']])) {
                $food_sales[$item['food_name']] = 0;
            }
            $food_sales[$item['food_name']] += $item['quantity'];
        }
        mysqli_stmt_close($items_stmt);
        
        $row['items'] = $items;
        $orders[] = $row;
    }
    mysqli_stmt_close($stmt);
    
    // Sort food sales
    arsort($food_sales);
    $top_foods = array_slice($food_sales, 0, 5, true);
    
    return [
        'orders' => $orders,
        'total_orders' => $total_orders,
        'total_revenue' => $total_revenue,
        'top_foods' => $top_foods,
        'month_name' => date('F Y', strtotime("$year-$month-01"))
    ];
}

// Get available months for dropdown
function getAvailableMonths() {
    global $conn;
    
    $query = "SELECT DISTINCT YEAR(order_date) as year, MONTH(order_date) as month 
              FROM orders 
              ORDER BY year DESC, month DESC";
    $result = mysqli_query($conn, $query);
    
    $months = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $months[] = [
            'year' => $row['year'],
            'month' => $row['month'],
            'name' => date('F Y', strtotime("{$row['year']}-{$row['month']}-01"))
        ];
    }
    return $months;
}

$reportData = getMonthlyReport($selected_month, $selected_year);
$available_months = getAvailableMonths();
?>

<style>
.reports-container {
    padding: 20px 0;
}

/* Filter Bar */
.filter-bar {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 30px;
}

.filter-bar select {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
}

.filter-bar select:focus {
    outline: none;
    border-color: #ff6b35;
}

.filter-bar button {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    color: white;
    padding: 10px 30px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s;
}

.filter-bar button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
}

/* Stats Cards */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
}

.stat-card i {
    font-size: 2.5rem;
    color: #ff6b35;
    margin-bottom: 10px;
}

.stat-card h2 {
    font-size: 2rem;
    font-weight: 800;
    color: white;
    margin: 10px 0;
}

.stat-card p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Top Foods List */
.top-foods {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 30px;
}

.top-foods h3 {
    color: #ff6b35;
    margin-bottom: 20px;
}

.food-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.food-name {
    font-weight: 500;
}

.food-rank {
    width: 30px;
    height: 30px;
    background: rgba(255, 107, 53, 0.2);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-weight: bold;
    color: #ff6b35;
}

.food-quantity {
    background: rgba(255, 107, 53, 0.2);
    padding: 4px 12px;
    border-radius: 20px;
    color: #ff6b35;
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
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.orders-table tr:hover {
    background: rgba(255, 107, 53, 0.05);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-pending { background: #f39c12; color: #000; }
.status-preparing { background: #3498db; color: white; }
.status-ready { background: #2ecc71; color: white; }
.status-delivered { background: #95a5a6; color: white; }

.btn-export {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    border: none;
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 20px;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
}

.empty-state {
    text-align: center;
    padding: 60px;
}

@media (max-width: 768px) {
    .stats-row {
        grid-template-columns: 1fr;
    }
    
    .orders-table {
        font-size: 0.8rem;
    }
}
</style>

<div class="reports-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-chart-line"></i> Monthly Reports</h1>
            <p class="text-white-50">View sales reports and analytics</p>
        </div>
        <button onclick="exportReport()" class="btn-export">
            <i class="fas fa-download"></i> Export Report
        </button>
    </div>
    
    <!-- Filter Bar -->
    <div class="filter-bar">
        <form method="GET" class="d-flex gap-3 flex-wrap align-items-end">
            <div>
                <label class="form-label">Select Month</label>
                <select name="month" class="form-select">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $selected_month == $m ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="form-label">Select Year</label>
                <select name="year" class="form-select">
                    <?php for ($y = 2023; $y <= date('Y') + 1; $y++): ?>
                        <option value="<?php echo $y; ?>" <?php echo $selected_year == $y ? 'selected' : ''; ?>>
                            <?php echo $y; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <button type="submit"><i class="fas fa-search"></i> Generate Report</button>
            </div>
        </form>
    </div>
    
    <?php if ($reportData['total_orders'] == 0): ?>
        <div class="empty-state">
            <i class="fas fa-chart-line fa-4x mb-3" style="color: rgba(255,255,255,0.3);"></i>
            <h4>No Orders Found</h4>
            <p>No orders were placed in <?php echo $reportData['month_name']; ?></p>
        </div>
    <?php else: ?>
        <!-- Stats Cards -->
        <div class="stats-row">
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <h2><?php echo $reportData['total_orders']; ?></h2>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign"></i>
                <h2>$<?php echo number_format($reportData['total_revenue'], 2); ?></h2>
                <p>Total Revenue</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h2>$<?php echo number_format($reportData['total_revenue'] / max($reportData['total_orders'], 1), 2); ?></h2>
                <p>Average Order Value</p>
            </div>
        </div>
        
        <!-- Top Foods -->
        <div class="top-foods">
            <h3><i class="fas fa-utensils"></i> Most Popular Items</h3>
            <?php if (empty($reportData['top_foods'])): ?>
                <p class="text-muted">No food sales data available</p>
            <?php else: ?>
                <?php $rank = 1; ?>
                <?php foreach ($reportData['top_foods'] as $food_name => $quantity): ?>
                    <div class="food-item">
                        <div>
                            <span class="food-rank"><?php echo $rank++; ?></span>
                            <span class="food-name"><?php echo htmlspecialchars($food_name); ?></span>
                        </div>
                        <div>
                            <span class="food-quantity"><?php echo $quantity; ?> sold</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Orders Table -->
        <div class="orders-table-container">
            <table class="orders-table">
                <thead>
                    32
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData['orders'] as $order): ?>
                            32
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td>
                                    <?php 
                                    $items_list = [];
                                    foreach ($order['items'] as $item) {
                                        $items_list[] = $item['food_name'] . ' x' . $item['quantity'];
                                    }
                                    echo implode(', ', array_slice($items_list, 0, 2));
                                    if (count($items_list) > 2) echo '...';
                                    ?>
                                </td>
                                <td>$<?php echo number_format($order['total'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    function exportReport() {
        <?php if ($reportData['total_orders'] > 0): ?>
            let csv = "Order ID,Customer,Items,Total,Status,Date\n";
            <?php foreach ($reportData['orders'] as $order): ?>
                let items = "<?php 
                    $items_list = [];
                    foreach ($order['items'] as $item) {
                        $items_list[] = $item['food_name'] . ' x' . $item['quantity'];
                    }
                    echo addslashes(implode(', ', $items_list));
                ?>";
                csv += `<?php echo $order['id']; ?>,"<?php echo addslashes($order['customer_name']); ?>","${items}",<?php echo $order['total']; ?>,"<?php echo $order['status']; ?>","<?php echo $order['order_date']; ?>"\n`;
            <?php endforeach; ?>
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'report_<?php echo $selected_year . '_' . $selected_month; ?>.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        <?php else: ?>
            alert('No data to export');
        <?php endif; ?>
    }
    // Add payment statistics
$paid_orders = 0;
$pending_payment = 0;

foreach ($reportData['orders'] as $order) {
    if ($order['payment_status'] == 'Paid') {
        $paid_orders++;
    } else {
        $pending_payment++;
    }
}
    </script>
    
    
    <?php include_once '../components/footer.php'; ?>