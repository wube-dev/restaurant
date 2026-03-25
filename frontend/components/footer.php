    </main>
    
    <footer class="mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> Restaurant System. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Logout function - works!
    function logout() {
        if (confirm('Are you sure you want to logout?')) {
            // Direct redirect to logout page
            window.location.href = '/restaurant/backend/logout.php';
        }
        return false;
    }
    
    // Add to cart function
   // Update cart count in header
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountSpan = document.getElementById('cartCount');
    
    if (cartCountSpan) {
        if (totalItems > 0) {
            cartCountSpan.textContent = totalItems;
            cartCountSpan.style.display = 'inline-block';
        } else {
            cartCountSpan.style.display = 'none';
        }
    }
}

// Call on page load
document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
</body>
</html>