<?php
$page_title = "Home";
include_once '../components/header.php';
?>

<!-- Hero Carousel Section -->
<div class="hero-carousel-section">
    <div class="carousel-container">
        <div class="carousel-slides" id="heroCarousel">
            <!-- Slide 1 -->
            <div class="carousel-slide active">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-1.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Welcome to Our Restaurant</h1>
                        <p class="carousel-subtitle">Experience the finest dining with authentic flavors</p>
                        <div class="carousel-buttons">
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <a href="register.php" class="btn btn-primary-custom btn-lg">Get Started</a>
                                <a href="menu.php" class="btn btn-outline-custom btn-lg ms-2">View Menu</a>
                            <?php else: ?>
                                <a href="menu.php" class="btn btn-primary-custom btn-lg me-2">Order Now</a>
                                <a href="my-orders.php" class="btn btn-outline-custom btn-lg">My Orders</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-2.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Delicious Food, Perfectly Prepared</h1>
                        <p class="carousel-subtitle">Made with fresh ingredients and passion</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Explore Menu</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-3.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Fast Delivery, Hot & Fresh</h1>
                        <p class="carousel-subtitle">Your favorite food delivered to your doorstep</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Order Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 4 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-4.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Special Offers Every Week</h1>
                        <p class="carousel-subtitle">Get amazing discounts on your favorite dishes</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">View Offers</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 5 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-5.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Family Dining Experience</h1>
                        <p class="carousel-subtitle">Perfect place for family gatherings and celebrations</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Book a Table</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 6 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-6.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Chef's Special Recipes</h1>
                        <p class="carousel-subtitle">Signature dishes crafted by our expert chefs</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Try Specials</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 7 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/restaurant/frontend/assets/images/hero-7.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Fresh Ingredients Daily</h1>
                        <p class="carousel-subtitle">We source only the freshest ingredients for you</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Navigation Dots -->
        <div class="carousel-dots" id="carouselDots"></div>
        
        <!-- Navigation Arrows -->
        <button class="carousel-arrow prev" id="prevSlide"><i class="fas fa-chevron-left"></i></button>
        <button class="carousel-arrow next" id="nextSlide"><i class="fas fa-chevron-right"></i></button>
    </div>
</div>

<!-- Features Section -->
<div class="container">
    <div class="row g-4 mb-5 mt-4">
        <div class="col-md-4">
            <div class="feature-card text-center p-4">
                <i class="fas fa-utensils fa-3x text-warning mb-3"></i>
                <h5 class="text-white">Quality Food</h5>
                <p class="text-white-50">Made with fresh ingredients and love</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card text-center p-4">
                <i class="fas fa-truck fa-3x text-warning mb-3"></i>
                <h5 class="text-white">Fast Delivery</h5>
                <p class="text-white-50">Quick delivery to your doorstep</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card text-center p-4">
                <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                <h5 class="text-white">24/7 Service</h5>
                <p class="text-white-50">Always ready to serve you</p>
            </div>
        </div>
    </div>
</div>

<!-- Popular Items Section -->
<div class="container">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <span class="section-badge">Popular Choices</span>
            <h2 class="text-white">Most Loved Dishes</h2>
            <p class="text-white-50">Try our most requested items loved by customers</p>
        </div>
    </div>

    <div class="row g-4">
        <?php
        require_once __DIR__ . '/../../backend/config/database.php';
        
        $query = "SELECT * FROM food_items WHERE is_available = 1 ORDER BY id DESC LIMIT 4";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0):
            while ($item = mysqli_fetch_assoc($result)):
        ?>
                <div class="col-md-6 col-lg-3">
                    <div class="food-card">
                        <div class="food-card-img">
                            <?php if ($item['image'] && file_exists('../../backend/uploads/' . $item['image'])): ?>
                                <img src="../../backend/uploads/<?php echo $item['image']; ?>" class="food-img" alt="<?php echo $item['name']; ?>">
                            <?php else: ?>
                                <div class="food-placeholder">
                                    <i class="fas fa-utensils fa-3x text-warning"></i>
                                </div>
                            <?php endif; ?>
                            <div class="food-overlay">
                                <span class="food-price-badge">$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                        </div>
                        <div class="food-card-body">
                            <h5 class="food-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="food-description"><?php echo htmlspecialchars(substr($item['description'], 0, 55)); ?>...</p>
                            <div class="food-card-footer">
                                <div class="food-rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                                    <button class="btn-add-cart" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)">
                                        <i class="fas fa-cart-plus"></i> Add
                                    </button>
                                <?php elseif (!isset($_SESSION['user_id'])): ?>
                                    <a href="login.php" class="btn-login-order">
                                        <i class="fas fa-lock"></i> Login
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        endif;
        ?>
    </div>
</div>

<!-- Call to Action Section -->
<div class="container">
    <div class="cta-section mt-5 text-center">
        <div class="cta-content">
            <h3 class="text-white">Craving Something Delicious?</h3>
            <p class="text-white-50 mb-4">Order now and get your favorite food delivered hot & fresh</p>
            <a href="menu.php" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-arrow-right"></i> Explore Full Menu
            </a>
        </div>
    </div>
</div>

<style>
/* ============================================
   Hero Carousel Styles
============================================ */
.hero-carousel-section {
    position: relative;
    width: 100%;
    height: 85vh;
    min-height: 600px;
    overflow: hidden;
    margin-top: -20px;
}

.carousel-container {
    position: relative;
    width: 100%;
    height: 100%;
}

.carousel-slides {
    position: relative;
    width: 100%;
    height: 100%;
}

.carousel-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
}

.carousel-slide.active {
    opacity: 1;
    visibility: visible;
}

.carousel-bg {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    animation: scaleZoom 10s ease-out infinite;
}

@keyframes scaleZoom {
    0% { transform: scale(1); }
    100% { transform: scale(1.08); }
}

.carousel-content {
    max-width: 800px;
    padding: 2rem;
    animation: fadeInUp 1s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.carousel-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    background: linear-gradient(135deg, #fff, #ffaa66);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.carousel-subtitle {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    color: rgba(255,255,255,0.95);
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
}

/* Navigation Dots */
.carousel-dots {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: all 0.3s;
}

.dot:hover {
    background: rgba(255,255,255,0.8);
    transform: scale(1.2);
}

.dot.active {
    background: #ff6b35;
    width: 30px;
    border-radius: 10px;
}

/* Navigation Arrows */
.carousel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s;
    z-index: 10;
    backdrop-filter: blur(5px);
}

.carousel-arrow:hover {
    background: #ff6b35;
    transform: translateY(-50%) scale(1.1);
}

.prev { left: 20px; }
.next { right: 20px; }

/* Feature Cards */
.feature-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    transition: all 0.3s;
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-10px);
    border-color: #ff6b35;
    box-shadow: 0 20px 40px rgba(255, 107, 53, 0.2);
}

/* Section Badge */
.section-badge {
    display: inline-block;
    background: rgba(255, 107, 53, 0.2);
    color: #ff6b35;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

/* Food Cards */
.food-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s;
    height: 100%;
}

.food-card:hover {
    transform: translateY(-10px);
    border-color: #ff6b35;
    box-shadow: 0 15px 35px rgba(255, 107, 53, 0.2);
}

.food-card-img {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.food-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.food-card:hover .food-img {
    transform: scale(1.1);
}

.food-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(255,107,53,0.2), rgba(255,107,53,0.05));
}

.food-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.7) 100%);
    opacity: 0;
    transition: opacity 0.3s;
    display: flex;
    align-items: flex-end;
    justify-content: flex-end;
    padding: 1rem;
}

.food-card:hover .food-overlay {
    opacity: 1;
}

.food-price-badge {
    background: #ff6b35;
    color: white;
    padding: 5px 12px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 0.9rem;
}

.food-card-body {
    padding: 1rem;
}

.food-title {
    font-size: 1rem;
    font-weight: 600;
    color: #ffaa66;
    margin-bottom: 0.5rem;
}

.food-description {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.7);
    margin-bottom: 1rem;
}

.food-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.food-rating i {
    font-size: 0.7rem;
}

.btn-add-cart {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 0.7rem;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-add-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,107,53,0.4);
}

.btn-login-order {
    background: transparent;
    border: 1px solid #ff6b35;
    border-radius: 20px;
    padding: 4px 10px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #ff6b35;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-login-order:hover {
    background: #ff6b35;
    color: white;
}

/* CTA Section */
.cta-section {
    margin: 4rem 0 2rem;
}

.cta-content {
    background: linear-gradient(135deg, rgba(255,107,53,0.2), rgba(255,59,47,0.1));
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,107,53,0.3);
    border-radius: 30px;
    padding: 3rem;
    transition: all 0.3s;
}

.cta-content:hover {
    transform: scale(1.01);
    border-color: #ff6b35;
}

/* Buttons */
.btn-primary-custom {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    color: white;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255,107,53,0.4);
    color: white;
}

.btn-outline-custom {
    border: 2px solid #ff6b35;
    background: transparent;
    border-radius: 50px;
    padding: 10px 28px;
    font-weight: 600;
    color: #ff6b35;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-outline-custom:hover {
    background: #ff6b35;
    color: white;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 992px) {
    .carousel-title { font-size: 2.5rem; }
    .hero-carousel-section { height: 70vh; min-height: 500px; }
}

@media (max-width: 768px) {
    .hero-carousel-section { height: 60vh; min-height: 450px; }
    .carousel-title { font-size: 1.8rem; }
    .carousel-subtitle { font-size: 0.9rem; }
    .carousel-arrow { width: 35px; height: 35px; font-size: 0.9rem; }
    .prev { left: 10px; }
    .next { right: 10px; }
    .food-card-img { height: 160px; }
    .cta-content { padding: 2rem; margin: 0 1rem; }
    .btn-primary-custom, .btn-outline-custom { padding: 8px 20px; font-size: 0.9rem; }
}

@media (max-width: 576px) {
    .carousel-title { font-size: 1.5rem; }
    .carousel-subtitle { font-size: 0.8rem; }
    .carousel-buttons .btn-lg { padding: 8px 16px; font-size: 0.8rem; }
    .carousel-content { padding: 1rem; }
}
</style>

<script>
// Hero Carousel JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dotsContainer = document.getElementById('carouselDots');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    let currentSlide = 0;
    let slideInterval;
    const intervalTime = 5000; // 5 seconds per slide
    
    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
    
    const dots = document.querySelectorAll('.dot');
    
    function goToSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
        
        // Reset timer
        resetInterval();
    }
    
    function nextSlide() {
        let next = currentSlide + 1;
        if (next >= slides.length) next = 0;
        goToSlide(next);
    }
    
    function prevSlide() {
        let prev = currentSlide - 1;
        if (prev < 0) prev = slides.length - 1;
        goToSlide(prev);
    }
    
    function startInterval() {
        slideInterval = setInterval(nextSlide, intervalTime);
    }
    
    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }
    
    // Event listeners
    prevBtn.addEventListener('click', () => {
        prevSlide();
        resetInterval();
    });
    
    nextBtn.addEventListener('click', () => {
        nextSlide();
        resetInterval();
    });
    
    // Pause on hover
    const carouselContainer = document.querySelector('.carousel-container');
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(slideInterval);
    });
    
    carouselContainer.addEventListener('mouseleave', () => {
        startInterval();
    });
    
    // Start the carousel
    startInterval();
});
</script>

<?php include_once '../components/footer.php'; ?>