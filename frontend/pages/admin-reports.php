<?php
// ============================================================
// Chapter 5.2 - Admin role required
// Chapter 4.3 - Retrieve aggregated monthly data (GROUP BY)
// Chapter 1.8 - Number formatting for revenue
// Chapter 2.5 - Loops to display report rows
// ============================================================
session_start();

require_once __DIR__ . "/../../backend/config/database.php";
require_once __DIR__ . "/../../backend/config/constants.php";
require_once __DIR__ . "/../../backend/middleware/AuthMiddleware.php";
require_once __DIR__ . "/../../backend/models/Order.php";

AuthMiddleware::requireRole(ROLE_ADMIN);

// Chapter 2.7 - GET: which month/year to show (defaults to current)
// Chapter 1.6 - Variables for selected month and year
$selected_year  = isset($_GET["year"])  ? (int)$_GET["year"]  : (int)date("Y");
$selected_month = isset($_GET["month"]) ? (int)$_GET["month"] : (int)date("n");

$order_model = new Order($conn);

// Chapter 4.3 - Retrieve aggregated stats for selected month
$stats = $order_model->getMonthlyStats($selected_year, $selected_month);

// Chapter 4.3 - Get most ordered food items this month
$top_foods_result = mysqli_query($conn,
    "SELECT f.name, SUM(oi.quantity) AS total_qty, SUM(oi.quantity * oi.unit_price) AS revenue
     FROM order_items oi
     JOIN orders o      ON oi.order_id = o.id
     JOIN food_items f  ON oi.food_id  = f.id
     WHERE YEAR(o.order_date)  = $selected_year
       AND MONTH(o.order_date) = $selected_month
     GROUP BY f.id, f.name
     ORDER BY total_qty DESC
     LIMIT 5"
);

// Chapter 4.3 - Get last 12 months summary for trend table
$trend_result = mysqli_query($conn,
    "SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month_label,
            COUNT(DISTINCT o.id) AS total_orders,
            SUM(oi.quantity * oi.unit_price) AS total_revenue
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     WHERE o.status = 'Delivered'
     GROUP BY month_label
     ORDER BY month_label DESC
     LIMIT 12"
);

// Build arrays from results (Chapter 2.4 - Arrays)
$top_foods   = [];
while ($row = mysqli_fetch_assoc($top_foods_result)) {
    $top_foods[] = $row;
}

$trend_data = [];
while ($row = mysqli_fetch_assoc($trend_result)) {
    $trend_data[] = $row;
}

// Chapter 1.7 - Strings: month name from number
$month_name = date("F", mktime(0, 0, 0, $selected_month, 1, $selected_year));

$page_title = "Monthly Reports";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports — Restaurant System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .report-stats { display:flex; gap:1rem; margin-bottom:1.5rem; flex-wrap:wrap; }
        .report-stat {
            flex:1; min-width:150px; background:#fff; border-radius:10px;
            padding:1.2rem; text-align:center;
            box-shadow:0 2px 8px rgba(46,95,163,0.09);
        }
        .report-stat .big-num { font-size:2rem; font-weight:800; margin-bottom:0.3rem; }
        .report-stat .label   { font-size:0.82rem; color:#888; }
        .filter-form { display:flex; gap:0.8rem; align-items:flex-end; flex-wrap:wrap; margin-bottom:1.5rem; }
    </style>
</head>
<body>

<?php require_once __DIR__ . "/../components/header.php"; ?>

<div class="page-container">

    <div class="page-header">
        <h1>Monthly Sales Report</h1>
        <p>View order statistics and revenue by month</p>
    </div>

    <!-- Chapter 2.7 - GET form: filter by month/year -->
    <div class="card">
        <form method="GET" class="filter-form">
            <div class="form-group" style="margin:0;">
                <label>Year</label>
                <select name="year" class="form-control">
                    <!-- Chapter 2.5 - for loop: last 3 years -->
                    <?php for ($y = (int)date("Y"); $y >= (int)date("Y") - 2; $y--): ?>
                        <option value="<?php echo $y; ?>"
                            <?php echo ($y === $selected_year) ? "selected" : ""; ?>>
                            <?php echo $y; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0;">
                <label>Month</label>
                <select name="month" class="form-control">
                    <!-- Chapter 2.5 - for loop: months 1–12 -->
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>"
                            <?php echo ($m === $selected_month) ? "selected" : ""; ?>>
                            <?php echo date("F", mktime(0,0,0,$m,1)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">View Report</button>
        </form>
    </div>

    <!-- Stats for selected month -->
    <h2 style="font-size:1.05rem; color:#1F3864; margin-bottom:1rem;">
        Report for <?php echo $month_name . " " . $selected_year; ?>
    </h2>

    <div class="report-stats">
        <div class="report-stat">
            <!-- Chapter 1.8 - Number: total orders -->
            <div class="big-num" style="color:#2E5FA3;">
                <?php echo (int)($stats["total_orders"] ?? 0); ?>
            </div>
            <div class="label">Total Orders</div>
        </div>
        <div class="report-stat">
            <!-- Chapter 1.8 - Number: format revenue to 2 decimal places -->
            <div class="big-num" style="color:#E8593C;">
                $<?php echo number_format((float)($stats["total_revenue"] ?? 0), 2); ?>
            </div>
            <div class="label">Total Revenue</div>
        </div>
        <div class="report-stat">
            <!-- Chapter 1.8 - Calculate average order value -->
            <?php
            $avg = ($stats["total_orders"] > 0)
                ? (float)$stats["total_revenue"] / (int)$stats["total_orders"]
                : 0;
            ?>
            <div class="big-num" style="color:#2E7D32;">
                $<?php echo number_format($avg, 2); ?>
            </div>
            <div class="label">Average Order Value</div>
        </div>
    </div>

    <!-- Top 5 food items this month -->
    <div class="card">
        <div class="card-title">Top 5 Most Ordered Items — <?php echo $month_name; ?></div>
        <!-- Chapter 2.1 - Conditional: empty check -->
        <?php if (empty($top_foods)): ?>
            <p style="color:#888; font-size:0.9rem;">No delivered orders this month.</p>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Food Item</th>
                            <th>Qty Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Chapter 2.5 - Loop with index counter -->
                        <?php foreach ($top_foods as $i => $food): ?>
                        <tr>
                            <!-- Chapter 1.8 - Numbers: rank = index + 1 -->
                            <td><?php echo ($i + 1); ?></td>
                            <td><?php echo htmlspecialchars($food["name"]); ?></td>
                            <td><?php echo (int)$food["total_qty"]; ?></td>
                            <td>$<?php echo number_format((float)$food["revenue"], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- 12-month trend table -->
    <div class="card">
        <div class="card-title">Last 12 Months Summary</div>
        <?php if (empty($trend_data)): ?>
            <p style="color:#888; font-size:0.9rem;">No data available yet.</p>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Total Orders</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trend_data as $row): ?>
                        <tr>
                            <!-- Chapter 1.7 - Strings: format month label -->
                            <td><?php echo htmlspecialchars($row["month_label"]); ?></td>
                            <td><?php echo (int)$row["total_orders"]; ?></td>
                            <td>$<?php echo number_format((float)$row["total_revenue"], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . "/../components/footer.php"; ?>
</body>
</html>
