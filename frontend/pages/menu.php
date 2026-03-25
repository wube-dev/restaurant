<?php
session_start();
$page_title = "Our Menu";
include_once '../components/header.php';

require_once __DIR__ . '/../../backend/models/Food.php';
$foodModel = new Food();
$foodItems = $foodModel->getAvailableItems();
?>

<style>
.menu-section {
    padding: 20px 0;
}

.menu-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.menu-card:hover {
    transform: translateY(-10px);
    border-color: #f39c12;
    box-shadow: 0 10px 30px rgba(243, 156, 18, 0.2);
}

.menu-card-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.5s;
}

.menu-card:hover .menu-card-image {
    transform: scale(1.05);
}

.menu-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.menu-card-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: #f39c12;
}

.menu-card-description {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 15px;
    flex: 1;
}

.menu-card-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f39c12;
    margin-bottom: 15px;
}

.menu-card-price small {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.5);
}

.btn-order {
    background: linear-gradient(135deg, #f39c12, #e67e22);
    border: none;
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: 600;
    width: 100%;
    transition: all 0.3s;
}

.btn-order:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
}

.btn-order:disabled {
    background: #6c757d;
    cursor: not-allowed;
    transform: none;
}

@media (max-width: 768px) {
    .menu-card-image {
        height: 200px;
    }
    
    .menu-card-title {
        font-size: 1.1rem;
    }
}
</style>

<div class="menu-section">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold">Our Menu</h1>
            <p class="lead text-white-50">Discover our delicious dishes made with love</p>
        </div>
    </div>
    
    <?php if (empty($foodItems)): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-3x mb-3"></i>
            <h4>No food items available at the moment</h4>
            <p>Please check back later!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($foodItems as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="menu-card">
                       <?php if ($item['image'] && file_exists('../../backend/uploads/' . $item['image'])): ?>
    <img src="../../backend/uploads/<?php echo $item['image']; ?>" class="menu-card-image" alt="<?php echo $item['name']; ?>">
<?php else: ?>
    <div class="menu-card-image d-flex align-items-center justify-content-center bg-secondary">
        <i class="fas fa-utensils fa-4x text-white-50"></i>
    </div>
<?php endif; ?>
                        
                        <div class="menu-card-body">
                            <h3 class="menu-card-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                            
                            <div class="menu-card-description">
                                <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                            </div>
                            
                            <div class="menu-card-price">
                                $<?php echo number_format($item['price'], 2); ?>
                                <small>per serving</small>
                            </div>
                            
                            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                                <button class="btn btn-order" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            <?php elseif (isset($_SESSION['user_id']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'staff')): ?>
                                <button class="btn btn-order" disabled>
                                    <i class="fas fa-lock"></i> Staff Access Only
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-order">
                                    <i class="fas fa-sign-in-alt"></i> Login to Order
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function addToCart(id, name, price) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existing = cart.find(item => item.id === id);
    
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ id: id, name: name, price: price, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Show success message with Go to Cart option
    const alert = document.createElement('div');
    alert.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3';
    alert.style.zIndex = '9999';
    alert.style.minWidth = '300px';
    alert.innerHTML = `
        <i class="fas fa-check-circle"></i> ${name} added to cart!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <hr class="my-2">
        <button onclick="goToCheckout()" class="btn btn-sm btn-warning w-100">
            <i class="fas fa-shopping-cart"></i> Go to Checkout
        </button>
    `;
    document.body.appendChild(alert);
    
    setTimeout(() => alert.remove(), 3000);
}

function goToCheckout() {
    window.location.href = 'checkout.php';
}
</script>

<?php include_once '../components/footer.php'; ?>