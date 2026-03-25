<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only customers can checkout
if ($_SESSION['role'] !== 'customer') {
    header('Location: index.php');
    exit;
}

$page_title = "Checkout";
include_once '../components/header.php';

// Get user details from database
require_once __DIR__ . '/../../backend/models/User.php';
$userModel = new User();
$user = $userModel->getById($_SESSION['user_id']);
?>

<style>
.checkout-container {
    padding: 20px 0;
    min-height: 70vh;
}

/* Cart Items */
.cart-section {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    flex-wrap: wrap;
    gap: 15px;
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item-info {
    flex: 2;
    min-width: 150px;
}

.cart-item-info h5 {
    margin: 0;
    color: #ff6b35;
    font-size: 1rem;
}

.cart-item-info p {
    margin: 5px 0 0;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
}

.cart-item-price {
    font-weight: bold;
    color: #ff6b35;
    min-width: 80px;
}

/* Quantity Controls */
.quantity-control {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 30px;
    padding: 5px 10px;
}

.quantity-control button {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 107, 53, 0.3);
    color: #ff6b35;
    font-size: 1.2rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.quantity-control button:hover {
    background: #ff6b35;
    color: white;
    transform: scale(1.1);
}

.quantity-control .quantity {
    min-width: 40px;
    text-align: center;
    font-weight: bold;
    color: white;
    font-size: 1rem;
}

.remove-item {
    background: rgba(231, 76, 60, 0.2);
    border: none;
    color: #e74c3c;
    padding: 8px 15px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.8rem;
}

.remove-item:hover {
    background: #e74c3c;
    color: white;
    transform: translateY(-2px);
}

/* Order Summary */
.summary-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 20px;
    position: sticky;
    top: 100px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.summary-total {
    font-size: 1.2rem;
    font-weight: bold;
    color: #ff6b35;
    border-top: 2px solid #ff6b35;
    margin-top: 10px;
    padding-top: 15px;
}

/* Form Styles */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 500;
}

.form-group input,
.form-group textarea {
    width: 100%;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 12px 15px;
    color: white;
    font-size: 1rem;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #ff6b35;
}

/* Payment Options */
.payment-option {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-option:hover {
    border-color: #ff6b35;
    background: rgba(255, 107, 53, 0.1);
}

.payment-option.active {
    border-color: #ff6b35;
    background: rgba(255, 107, 53, 0.15);
}

.payment-option input {
    margin-right: 10px;
}

.payment-option label {
    cursor: pointer;
    margin-bottom: 5px;
    font-weight: 500;
}

.payment-option small {
    display: block;
    color: rgba(255, 255, 255, 0.6);
    margin-top: 5px;
    padding-left: 25px;
}

.bank-details {
    background: rgba(255, 107, 53, 0.1);
    border-radius: 12px;
    padding: 15px;
    margin-top: 10px;
    display: none;
}

.bank-details.show {
    display: block;
    animation: fadeIn 0.3s ease;
}

.bank-details p {
    margin: 8px 0;
    font-size: 0.9rem;
}

.bank-details i {
    color: #ff6b35;
    margin-right: 8px;
    width: 20px;
}

.btn-place-order {
    width: 100%;
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 14px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    margin-top: 20px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-place-order:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
}

.btn-place-order:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart i {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.3);
    margin-bottom: 20px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .quantity-control {
        justify-content: center;
    }
    
    .summary-card {
        position: static;
        margin-top: 20px;
    }
}
</style>

<div class="checkout-container">
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Items with Quantity Controls -->
            <div class="cart-section">
                <h4><i class="fas fa-shopping-cart"></i> Your Order <span id="itemCount"></span></h4>
                <div id="cart-items-list"></div>
            </div>
            
            <!-- Delivery Information -->
            <div class="cart-section">
                <h4><i class="fas fa-truck"></i> Delivery Information</h4>
                
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Phone Number</label>
                    <input type="tel" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="Enter your phone number">
                    <small class="text-muted">We'll contact you for delivery confirmation</small>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Delivery Address *</label>
                    <textarea id="address" rows="3" placeholder="Enter your full delivery address (House No, Street, City, Landmark)"></textarea>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="summary-card">
                <h4><i class="fas fa-receipt"></i> Order Summary</h4>
                <div id="summary-details"></div>
                
                <!-- Payment Method -->
                <div class="mt-4">
                    <label class="fw-bold mb-2"><i class="fas fa-credit-card"></i> Payment Method</label>
                    
                    <div class="payment-option" onclick="selectPayment('COD')">
                        <input type="radio" name="payment_method" id="cod" value="COD" checked>
                        <label for="cod"><strong>Cash on Delivery</strong></label>
                        <small>Pay in cash when your order arrives</small>
                    </div>
                    
                    <div class="payment-option" onclick="selectPayment('bank')">
                        <input type="radio" name="payment_method" id="bank" value="Bank Transfer">
                        <label for="bank"><strong>Bank Transfer (Optional)</strong></label>
                        <small>Transfer money before delivery</small>
                    </div>
                    
                    <div id="bankDetails" class="bank-details">
                        <p><i class="fas fa-university"></i> <strong>Commercial Bank of Ethiopia</strong></p>
                        <p><i class="fas fa-hashtag"></i> Account: <strong>1000 1234 5678</strong></p>
                        <p><i class="fas fa-user"></i> Name: <strong>Restaurant System</strong></p>
                        <hr>
                        <p><i class="fas fa-info-circle"></i> Use <strong>Order ID</strong> as reference</p>
                        <p class="text-warning"><i class="fas fa-clock"></i> Order confirmed after payment verification</p>
                    </div>
                </div>
                
                <button onclick="placeOrder()" class="btn-place-order" id="placeOrderBtn">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

// Load cart from localStorage
function loadCart() {
    cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartList = document.getElementById('cart-items-list');
    const summaryDiv = document.getElementById('summary-details');
    
    if (cart.length === 0) {
        cartList.innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h5>Your cart is empty</h5>
                <p>Add items from the menu to continue</p>
                <a href="menu.php" class="btn btn-primary-custom">Browse Menu</a>
            </div>
        `;
        summaryDiv.innerHTML = '<p class="text-center text-muted">Cart is empty</p>';
        document.getElementById('placeOrderBtn').disabled = true;
        document.getElementById('itemCount').innerHTML = '';
        return;
    }
    
    let itemsHtml = '';
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        itemsHtml += `
            <div class="cart-item" data-index="${index}">
                <div class="cart-item-info">
                    <h5>${item.name}</h5>
                    <p>$${item.price.toFixed(2)} each</p>
                </div>
                <div class="cart-item-price">
                    <div class="quantity-control">
                        <button onclick="updateQuantity(${index}, -1)">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                </div>
                <div class="cart-item-price">
                    $${itemTotal.toFixed(2)}
                </div>
                <button class="remove-item" onclick="removeItem(${index})">
                    <i class="fas fa-trash-alt"></i> Remove
                </button>
            </div>
        `;
    });
    
    cartList.innerHTML = itemsHtml;
    document.getElementById('itemCount').innerHTML = `(${cart.reduce((sum, i) => sum + i.quantity, 0)} items)`;
    
    const deliveryFee = subtotal > 20 ? 0 : 3.99;
    const total = subtotal + deliveryFee;
    
    summaryDiv.innerHTML = `
        <div class="summary-row">
            <span>Subtotal (${cart.reduce((sum, i) => sum + i.quantity, 0)} items):</span>
            <span>$${subtotal.toFixed(2)}</span>
        </div>
        <div class="summary-row">
            <span>Delivery Fee:</span>
            <span>${deliveryFee === 0 ? 'FREE' : '$' + deliveryFee.toFixed(2)}</span>
        </div>
        <div class="summary-row summary-total">
            <span>Total:</span>
            <span>$${total.toFixed(2)}</span>
        </div>
        ${subtotal > 20 ? '<small class="text-success"><i class="fas fa-truck"></i> Free delivery on orders over $20</small>' : '<small class="text-muted">Add $' + (20 - subtotal).toFixed(2) + ' more for free delivery</small>'}
    `;
    
    document.getElementById('placeOrderBtn').disabled = false;
}

// Update quantity
function updateQuantity(index, change) {
    const item = cart[index];
    const newQuantity = item.quantity + change;
    
    if (newQuantity <= 0) {
        removeItem(index);
    } else {
        item.quantity = newQuantity;
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart();
    }
}

// Remove item
function removeItem(index) {
    if (confirm('Remove this item from cart?')) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart();
    }
}

// Select payment method
function selectPayment(type) {
    const codRadio = document.getElementById('cod');
    const bankRadio = document.getElementById('bank');
    const bankDetails = document.getElementById('bankDetails');
    
    if (type === 'COD') {
        codRadio.checked = true;
        bankRadio.checked = false;
        bankDetails.classList.remove('show');
    } else {
        codRadio.checked = false;
        bankRadio.checked = true;
        bankDetails.classList.add('show');
    }
}

// Place order
async function placeOrder() {
    const address = document.getElementById('address').value;
    const phone = document.getElementById('phone').value;
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const placeBtn = document.getElementById('placeOrderBtn');
    
    // Validate
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    if (!address.trim()) {
        alert('Please enter your delivery address');
        document.getElementById('address').focus();
        return;
    }
    
    if (address.trim().length < 10) {
        alert('Please enter a complete delivery address');
        return;
    }
    
    // Prepare order data
    const orderData = {
        address: address.trim(),
        phone: phone.trim(),
        payment_method: paymentMethod,
        items: cart.map(item => ({
            food_id: item.id,
            quantity: item.quantity
        }))
    };
    
    // Disable button
    placeBtn.disabled = true;
    placeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Placing Order...';
    
    try {
        const response = await fetch('/restaurant/backend/api/orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(orderData)
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            // Clear cart
            localStorage.removeItem('cart');
            
            let message = '✓ ORDER PLACED SUCCESSFULLY!\n\n';
            message += '━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n';
            message += 'Order #: ' + data.order_id + '\n';
            message += 'Status: Pending\n';
            message += 'Payment: ' + (paymentMethod === 'COD' ? 'Cash on Delivery' : 'Bank Transfer (Pending)') + '\n';
            message += '━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n';
            
            if (paymentMethod === 'Bank Transfer') {
                message += '💰 BANK TRANSFER DETAILS:\n';
                message += 'Bank: Commercial Bank of Ethiopia\n';
                message += 'Account: 1000 1234 5678\n';
                message += 'Name: Restaurant System\n';
                message += 'Reference: ORDER #' + data.order_id + '\n\n';
                message += '⚠️ Order will be confirmed after payment verification\n\n';
            }
            
            message += '🍽️ Track your order in "My Orders" page\n';
            message += 'Thank you for ordering!';
            
            alert(message);
            window.location.href = 'my-orders.php';
        } else {
            alert('Error: ' + data.message);
            placeBtn.disabled = false;
            placeBtn.innerHTML = '<i class="fas fa-check-circle"></i> Place Order';
        }
    } catch(error) {
        alert('Failed to place order. Please try again.');
        placeBtn.disabled = false;
        placeBtn.innerHTML = '<i class="fas fa-check-circle"></i> Place Order';
        console.error('Error:', error);
    }
}

// Load cart on page load
document.addEventListener('DOMContentLoaded', loadCart);
</script>

<style>
.btn-primary-custom {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 10px 25px;
    color: white;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
    color: white;
}
</style>

<?php include_once '../components/footer.php'; ?>