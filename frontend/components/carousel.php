<!-- Hero Carousel - Premium Version -->
<div class="hero-carousel-section">
    <div class="carousel-container">
        <div class="carousel-slides" id="heroCarousel">
            
            <!-- Slide 1 -->
            <div class="carousel-slide active">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.75)), url('/restaurant/frontend/assets/images/hero-1.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Welcome to Our Restaurant</h1>
                        <p class="carousel-subtitle">Experience authentic flavors & unforgettable moments</p>
                        <div class="carousel-buttons">
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <a href="register.php" class="btn btn-primary-custom btn-lg">Get Started Free</a>
                                <a href="menu.php" class="btn btn-outline-custom btn-lg ms-3">Browse Menu</a>
                            <?php else: ?>
                                <a href="menu.php" class="btn btn-primary-custom btn-lg">Order Now</a>
                                <a href="my-orders.php" class="btn btn-outline-custom btn-lg ms-3">My Orders</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.75)), url('/restaurant/frontend/assets/images/hero-2.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Crafted with Passion</h1>
                        <p class="carousel-subtitle">Fresh ingredients • Masterful preparation • Pure delight</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Explore Our Menu</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide">
                <div class="carousel-bg" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.75)), url('/restaurant/frontend/assets/images/hero-3.jpg');">
                    <div class="carousel-content">
                        <h1 class="carousel-title">Fast & Fresh Delivery</h1>
                        <p class="carousel-subtitle">Hot meals delivered straight to your door in minutes</p>
                        <div class="carousel-buttons">
                            <a href="menu.php" class="btn btn-primary-custom btn-lg">Order Now</a>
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

<style>
.hero-carousel-section {
    position: relative;
    width: 100%;
    height: 92vh;
    min-height: 620px;
    overflow: hidden;
    margin-top: -20px;
}

.carousel-container {
    position: relative;
    width: 100%;
    height: 100%;
}

.carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity 1s ease-in-out, visibility 1s ease-in-out;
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
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
    animation: subtleZoom 12s ease infinite alternate;
}

@keyframes subtleZoom {
    from { transform: scale(1.02); }
    to   { transform: scale(1.08); }
}

.carousel-content {
    max-width: 820px;
    padding: 2.5rem 1.5rem;
    z-index: 2;
    animation: fadeUp 1.2s ease forwards;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(50px); }
    to   { opacity: 1; transform: translateY(0); }
}

.carousel-title {
    font-size: 3.8rem;
    font-weight: 800;
    line-height: 1.1;
    color: #fff;
    text-shadow: 0 4px 20px rgba(0,0,0,0.6);
    margin-bottom: 1rem;
    background: linear-gradient(90deg, #ffffff, #ffdd99);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.carousel-subtitle {
    font-size: 1.35rem;
    color: rgba(255,255,255,0.95);
    margin-bottom: 2.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    font-weight: 400;
}

/* Bright & Beautiful Buttons */
.btn-primary-custom {
    background: linear-gradient(135deg, #ff6b35, #ff3b2f);
    border: none;
    border-radius: 50px;
    padding: 14px 36px;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
    transition: all 0.4s ease;
}

.btn-primary-custom:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 15px 35px rgba(255, 107, 53, 0.6);
    color: white;
}

.btn-outline-custom {
    border: 2px solid #ffdd99;
    background: transparent;
    border-radius: 50px;
    padding: 13px 34px;
    font-size: 1.1rem;
    font-weight: 600;
    color: #ffdd99;
    transition: all 0.4s ease;
    backdrop-filter: blur(8px);
}

.btn-outline-custom:hover {
    background: #ffdd99;
    color: #1a1a1a;
    border-color: #ffdd99;
    transform: translateY(-4px);
}

/* Navigation Dots */
.carousel-dots {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 14px;
    z-index: 10;
}

.dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: all 0.4s ease;
    border: 2px solid transparent;
}

.dot:hover {
    background: rgba(255,255,255,0.9);
    transform: scale(1.3);
}

.dot.active {
    background: #ff6b35;
    width: 38px;
    border-radius: 20px;
    border-color: #fff;
}

/* Navigation Arrows */
.carousel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.45);
    border: none;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    color: white;
    font-size: 1.4rem;
    cursor: pointer;
    transition: all 0.4s ease;
    z-index: 10;
    backdrop-filter: blur(10px);
}

.carousel-arrow:hover {
    background: #ff6b35;
    transform: translateY(-50%) scale(1.15);
    box-shadow: 0 0 25px rgba(255,107,53,0.6);
}

.prev { left: 30px; }
.next { right: 30px; }

/* Responsive */
@media (max-width: 992px) {
    .carousel-title { font-size: 2.8rem; }
    .carousel-subtitle { font-size: 1.15rem; }
}

@media (max-width: 576px) {
    .carousel-title { font-size: 2.2rem; }
    .hero-carousel-section { height: 85vh; min-height: 520px; }
    .carousel-arrow { width: 42px; height: 42px; font-size: 1.1rem; }
}
</style>

<script>
// Simple & Smooth Carousel Script
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dotsContainer = document.getElementById('carouselDots');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    let currentSlide = 0;
    let slideInterval;

    // Create dots
    slides.forEach((_, i) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
    });

    const dots = document.querySelectorAll('.dot');

    function goToSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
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
        slideInterval = setInterval(nextSlide, 6000);
    }

    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    prevBtn.addEventListener('click', () => { prevSlide(); });
    nextBtn.addEventListener('click', () => { nextSlide(); });

    // Pause on hover
    document.querySelector('.carousel-container').addEventListener('mouseenter', () => clearInterval(slideInterval));
    document.querySelector('.carousel-container').addEventListener('mouseleave', () => startInterval());

    startInterval();
});
</script>