// ============================================================
// assets/js/orders.js
// Chapter 2.5 - Loops to build order UI dynamically
// Chapter 2.1 - Conditionals for status badge colors
// ============================================================

/**
 * Returns a status badge HTML string
 * Chapter 2.1 - switch statement
 */
function statusBadge(status) {
    var colors = {
        "Pending":   "badge-pending",
        "Preparing": "badge-preparing",
        "Ready":     "badge-ready",
        "Delivered": "badge-delivered",
    };
    var cls = colors[status] || "badge-pending";
    return `<span class="badge ${cls}">${status}</span>`;
}

/**
 * Confirm before submitting a destructive action
 */
function confirmDelete(message) {
    return confirm(message || "Are you sure you want to delete this?");
}

/**
 * Auto-refresh the staff orders page every 30 seconds
 * so staff always see the latest orders
 */
function startAutoRefresh(intervalSeconds) {
    // Chapter 2.5 - setInterval is a JS loop equivalent
    setInterval(function () {
        window.location.reload();
    }, intervalSeconds * 1000);
}
