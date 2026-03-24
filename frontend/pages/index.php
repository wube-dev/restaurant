<?php
$page_title = "Home";
include_once '../components/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Our Restaurant</h1>
        <p class="lead mb-4">Delicious food delivered to your doorstep</p>
        
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-primary-custom btn-lg">Get Started</a>
            <a href="menu.php" class="btn btn-outline-custom btn-lg ms-2">View Menu</a>
        <?php else: ?>
            <p class="text-warning mb-3">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
            <a href="menu.php" class="btn btn-primary-custom btn-lg me-2">Order Now</a>
            <a href="my-orders.php" class="btn btn-outline-custom btn-lg">My Orders</a>
        <?php endif; ?>
    </div>
</div>

<!-- Features -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="glass-card text-center p-4">
            <i class="fas fa-utensils fa-3x text-warning mb-3"></i>
            <h5 class="text-white">Quality Food</h5>
            <p class="text-white-50">Made with fresh ingredients</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card text-center p-4">
            <i class="fas fa-truck fa-3x text-warning mb-3"></i>
            <h5 class="text-white">Fast Delivery</h5>
            <p class="text-white-50">Quick to your doorstep</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card text-center p-4">
            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
            <h5 class="text-white">24/7 Service</h5>
            <p class="text-white-50">Always ready to serve</p>
        </div>
    </div>
</div>

<!-- Popular Items -->
<div class="row mb-4">
    <div class="col-12 text-center">
        <h2 class="text-white">Popular Items</h2>
        <p class="text-white-50">Try our most loved dishes</p>
    </div>
</div>

<div class="row g-4">
    <?php
    require_once __DIR__ . '/../../backend/config/database.php';
    
    $query = "SELECT * FROM food_items WHERE is_available = 1 LIMIT 4";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($item = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card">
                    <div class="food-img-container">
                        <?php if ($item['image'] && file_exists('../../backend/uploads/' . $item['image'])): ?>
                            <img src="../../backend/uploads/<?php echo $item['image']; ?>" class="food-img" alt="<?php echo $item['name']; ?>">
                        <?php else: ?>
                            <div class="food-img d-flex align-items-center justify-content-center bg-dark">
                                <i class="fas fa-utensils fa-4x text-warning"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h5 class="text-white"><?php echo htmlspecialchars($item['name']); ?></h5>
                        <p class="text-white-50 small"><?php echo htmlspecialchars(substr($item['description'], 0, 60)); ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h4 text-warning mb-0">$<?php echo number_format($item['price'], 2); ?></span>
                            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                                <button class="btn btn-primary-custom btn-sm" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)">
                                    <i class="fas fa-cart-plus"></i> Add
                                </button>
                            <?php elseif (!isset($_SESSION['user_id'])): ?>
                                <a href="login.php" class="btn btn-outline-custom btn-sm">Login</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>

<?php include_once '../components/footer.php'; ?>