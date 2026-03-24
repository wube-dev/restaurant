// ============================================================
// assets/js/auth.js
// Chapter 2.2 - Validate Form Data (client side)
// Chapter 2.9 - Introduction to Regular Expressions
// ============================================================

/**
 * Validate the login form before POST
 * Returns true if valid, false if errors found
 */
function validateLoginForm() {
    var email    = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value.trim();
    var errors   = [];

    // Chapter 2.1 - Conditionals
    if (email === "")           errors.push("Email is required.");
    if (password === "")        errors.push("Password is required.");
    if (password.length < 6)   errors.push("Password must be at least 6 characters.");

    // Chapter 2.9 - Regular expression for basic email format
    var emailRegex = /^[\w\-]+\@[\w\-]+\.[\w\-]+$/;
    if (!emailRegex.test(email)) errors.push("Please enter a valid email address.");

    if (errors.length > 0) {
        alert(errors.join("\n"));
        return false;
    }
    return true;
}

/**
 * Validate the registration form before POST
 * Chapter 2.9 - preg_match equivalents in JavaScript
 */
function validateRegisterForm() {
    var name     = document.getElementById("name").value.trim();
    var email    = document.getElementById("email").value.trim();
    var phone    = document.getElementById("phone") ? document.getElementById("phone").value.trim() : "";
    var password = document.getElementById("password").value;
    var confirm  = document.getElementById("confirm_password").value;
    var errors   = [];

    // Chapter 1.8 - strlen equivalent: check length
    if (name.length < 2)        errors.push("Name must be at least 2 characters.");

    // Chapter 2.9 - Email regex
    if (!/^[\w\-]+\@[\w\-]+\.[\w\-]+$/.test(email))
        errors.push("Please enter a valid email address.");

    // Chapter 2.9 - Phone: digits only, 9–15 chars
    if (phone !== "" && !/^[0-9]{9,15}$/.test(phone))
        errors.push("Phone must contain only digits (9–15 digits).");

    if (password.length < 6)    errors.push("Password must be at least 6 characters.");

    // Chapter 2.1 - Comparison operator !==
    if (password !== confirm)   errors.push("Passwords do not match.");

    if (errors.length > 0) {
        alert(errors.join("\n"));
        return false;
    }
    return true;
}
