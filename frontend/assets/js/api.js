// ============================================================
// assets/js/api.js
// Chapter 2.3 - Send Values to a Script (fetch/AJAX calls)
// Chapter 2.7 - GET and POST from JavaScript
// ============================================================

// Base URL for backend
const API_BASE = "/restaurant/backend/index.php";

/**
 * Chapter 2.7 - POST: send JSON data to a controller
 * @param {string} controller  - e.g. "auth", "food", "order"
 * @param {string} action      - e.g. "login", "create"
 * @param {object} data        - key/value pairs to send
 */
async function apiPost(controller, action, data = {}) {
    // Build form data (simulates HTML form POST)
    const formData = new FormData();
    Object.keys(data).forEach(key => formData.append(key, data[key]));

    const response = await fetch(`${API_BASE}?controller=${controller}&action=${action}`, {
        method: "POST",
        body: formData,
    });

    return response.json();
}

/**
 * Chapter 2.7 - GET: retrieve data from a controller
 * @param {string} controller
 * @param {string} action
 * @param {object} params  - query string parameters
 */
async function apiGet(controller, action, params = {}) {
    // Chapter 1.7 - String manipulation: build query string
    const queryString = Object.keys(params)
        .map(k => `${encodeURIComponent(k)}=${encodeURIComponent(params[k])}`)
        .join("&");

    const url = `${API_BASE}?controller=${controller}&action=${action}&${queryString}`;
    const response = await fetch(url);
    return response.json();
}

/**
 * Chapter 2.1 - Conditionals: show an alert message on the page
 * @param {string} message
 * @param {string} type  - "success" | "danger" | "info" | "warning"
 * @param {string} containerId  - ID of the element to insert into
 */
function showAlert(message, type = "info", containerId = "alertBox") {
    const box = document.getElementById(containerId);
    if (!box) return;
    box.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    // Auto-clear after 4 seconds
    setTimeout(() => { box.innerHTML = ""; }, 4000);
}
