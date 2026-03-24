<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$page_title = "Register";
include_once '../components/header.php';
?>

<style>
/* Register Page Specific Styles */
.register-container {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    padding: 40px 0;
}

.register-card {
    background: rgba(15, 15, 17, 0.6);
    backdrop-filter: blur(20px);
    border-radius: 30px;
    padding: 40px;
    width: 100%;
    max-width: 500px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    transition: transform 0.3s ease;
}

.register-card:hover {
    transform: translateY(-5px);
    border-color: rgba(243, 156, 18, 0.3);
}

.register-header {
    text-align: center;
    margin-bottom: 30px;
}

.register-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f39c12, #e67e22);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 25px rgba(243, 156, 18, 0.3);
}

.register-icon i {
    font-size: 40px;
    color: white;
}

.register-header h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #fff, #f39c12);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.register-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 14px;
}

.input-group-custom {
    margin-bottom: 20px;
    position: relative;
}

.input-group-custom i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #f39c12;
    font-size: 18px;
    z-index: 1;
}

.input-group-custom input {
    width: 100%;
    padding: 14px 15px 14px 45px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    color: white;
    font-size: 15px;
    transition: all 0.3s;
}

.input-group-custom input:focus {
    outline: none;
    border-color: #f39c12;
    background: rgba(255, 255, 255, 0.1);
    box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
}

.input-group-custom input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.input-group-custom select {
    width: 100%;
    padding: 14px 15px 14px 45px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    color: white;
    font-size: 15px;
    transition: all 0.3s;
    cursor: pointer;
}

.input-group-custom select:focus {
    outline: none;
    border-color: #f39c12;
}

.input-group-custom select option {
    background: #1a1a1f;
    color: white;
}

.name-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.password-strength {
    margin-top: 5px;
    font-size: 12px;
}

.strength-bar {
    height: 3px;
    background: rgba(255,255,255,0.1);
    border-radius: 3px;
    margin-top: 8px;
    overflow: hidden;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: width 0.3s;
}

.register-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #f39c12, #e67e22);
    border: none;
    border-radius: 15px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 10px;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(243, 156, 18, 0.4);
}

.register-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.register-footer a {
    color: #f39c12;
    text-decoration: none;
    font-weight: 500;
}

.register-footer a:hover {
    text-decoration: underline;
}

.terms {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
    font-size: 13px;
    color: rgba(255,255,255,0.6);
}

.terms input {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.terms a {
    color: #f39c12;
    text-decoration: none;
}

.alert-custom {
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: none;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .register-card {
        padding: 30px 25px;
        margin: 20px;
    }
    
    .name-group {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <div class="register-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p>Join us and start ordering delicious food</p>
        </div>
        
        <div id="errorMessage" class="alert-custom" style="background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: #e74c3c;"></div>
        <div id="successMessage" class="alert-custom" style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71;"></div>
        
        <form id="registerForm">
            <div class="name-group">
                <div class="input-group-custom">
                    <i class="fas fa-user"></i>
                    <input type="text" id="first_name" placeholder="First Name" required>
                </div>
                <div class="input-group-custom">
                    <i class="fas fa-user"></i>
                    <input type="text" id="last_name" placeholder="Last Name" required>
                </div>
            </div>
            
            <div class="input-group-custom">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" placeholder="Email Address" required>
            </div>
            
            <div class="input-group-custom">
                <i class="fas fa-phone"></i>
                <input type="tel" id="phone" placeholder="Phone Number (optional)">
            </div>
            
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Password" required onkeyup="checkPasswordStrength()">
                <div class="password-strength">
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <span id="strengthText" style="color: rgba(255,255,255,0.5);"></span>
                </div>
            </div>
            
            <div class="input-group-custom">
                <i class="fas fa-check-circle"></i>
                <input type="password" id="confirm_password" placeholder="Confirm Password" required>
            </div>
            
            <div class="terms">
                <input type="checkbox" id="terms" required>
                <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
            </div>
            
            <button type="submit" class="register-btn" id="registerBtn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="register-footer">
            <p>Already have an account? <a href="login.php">Sign In</a></p>
        </div>
    </div>
</div>

<script>
function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    let strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    let width = (strength / 5) * 100;
    let color = '#e74c3c';
    let text = 'Very Weak';
    
    if (strength >= 4) {
        color = '#2ecc71';
        text = 'Strong';
    } else if (strength >= 3) {
        color = '#f39c12';
        text = 'Good';
    } else if (strength >= 2) {
        color = '#e67e22';
        text = 'Weak';
    }
    
    strengthFill.style.width = width + '%';
    strengthFill.style.backgroundColor = color;
    strengthText.textContent = text;
}

document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const firstName = document.getElementById('first_name').value;
    const lastName = document.getElementById('last_name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const terms = document.getElementById('terms').checked;
    
    const errorDiv = document.getElementById('errorMessage');
    const successDiv = document.getElementById('successMessage');
    const registerBtn = document.getElementById('registerBtn');
    
    // Hide previous messages
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    
    // Validate
    if (!firstName || !lastName || !email || !password) {
        showError('Please fill in all required fields');
        return;
    }
    
    if (password !== confirmPassword) {
        showError('Passwords do not match');
        return;
    }
    
    if (password.length < 6) {
        showError('Password must be at least 6 characters');
        return;
    }
    
    if (!terms) {
        showError('Please accept the Terms of Service');
        return;
    }
    
    // Disable button
    registerBtn.disabled = true;
    registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...';
    
    try {
        const response = await fetch('/restaurant/backend/api/register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                name: firstName + ' ' + lastName,
                email: email,
                phone: phone,
                password: password
            })
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            showSuccess(data.message);
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 2000);
        } else {
            showError(data.message);
            registerBtn.disabled = false;
            registerBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
        }
    } catch(error) {
        showError('Registration failed. Please try again.');
        registerBtn.disabled = false;
        registerBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
        console.error('Error:', error);
    }
});

function showError(message) {
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
    errorDiv.style.display = 'block';
    setTimeout(() => {
        errorDiv.style.display = 'none';
    }, 5000);
}

function showSuccess(message) {
    const successDiv = document.getElementById('successMessage');
    successDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
    successDiv.style.display = 'block';
}
</script>

<?php include_once '../components/footer.php'; ?>