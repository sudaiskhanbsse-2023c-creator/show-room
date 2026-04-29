<?php
/**
 * Database Configuration File
 * Production-level vehicle showroom application
 * 
 * @author Vehicle Showroom Team
 * @version 1.0
 */

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'vehicle_showroom');

// Application Configuration
define('APP_NAME', 'Premium Motors');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_VEHICLES', 5);
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FORMATS', ['jpg', 'jpeg', 'png', 'gif']);

// WhatsApp Configuration
define('WHATSAPP_NUMBER', '923001234567'); // Update with your number

// Admin Settings
define('ADMIN_PASSWORD', 'admin123'); // Change this to a secure password

// Timezone
date_default_timezone_set('Asia/Karachi');

/**
 * Database Connection
 * Establish MySQLi connection with error handling
 */
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    // Log error and display user-friendly message
    error_log($e->getMessage());
    die("Database connection error. Please try again later.");
}

/**
 * Helper Functions
 */

/**
 * Sanitize input data
 * @param mixed $data - Data to sanitize
 * @return mixed - Sanitized data
 */
function sanitize($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return $conn->real_escape_string(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}

/**
 * Format currency to PKR
 * @param float $amount - Amount to format
 * @return string - Formatted currency
 */
function formatCurrency($amount) {
    return 'PKR ' . number_format($amount, 0);
}

/**
 * Get vehicle count
 * @return int - Total vehicle count
 */
function getVehicleCount() {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM vehicles");
    $row = $result->fetch_assoc();
    return $row['count'];
}

/**
 * Check if vehicle limit is reached
 * @return bool - True if limit reached
 */
function isVehicleLimitReached() {
    return getVehicleCount() >= MAX_VEHICLES;
}

/**
 * Log activity (for future analytics)
 * @param string $action - Action performed
 * @param string $details - Action details
 */
function logActivity($action, $details = '') {
    $timestamp = date('Y-m-d H:i:s');
    $message = "[$timestamp] $action - $details\n";
    error_log($message, 3, __DIR__ . '/../logs/activity.log');
}

?>
