<?php
/**
 * Contact Form API
 * Handles contact form submissions
 * 
 * @author Vehicle Showroom Team
 * @version 1.0
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    // Validate required fields
    $required = ['name', 'email', 'phone', 'message'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    // Sanitize inputs
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $message = sanitize($_POST['message']);
    $vehicleId = intval($_POST['interested_vehicle_id'] ?? 0);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email address");
    }
    
    // Validate phone (basic validation)
    if (strlen($phone) < 10) {
        throw new Exception("Invalid phone number");
    }
    
    // Validate message length
    if (strlen($message) < 10) {
        throw new Exception("Message is too short");
    }
    
    // Insert into database
    $query = "INSERT INTO contact_messages (name, email, phone, message, interested_vehicle_id, created_at) 
              VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ssssi", $name, $email, $phone, $message, $vehicleId);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to submit contact message: " . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity
    logActivity('CONTACT_SUBMITTED', "From: $name ($email)");
    
    // Send email notification (optional - implement based on your server setup)
    // sendEmailNotification($name, $email, $phone, $message);
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! We will contact you soon.',
        'contact_id' => $conn->insert_id
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Send email notification (optional)
 * Uncomment and configure for your mail server
 */
function sendEmailNotification($name, $email, $phone, $message) {
    // You can implement email sending here
    // Example using mail() or PHPMailer
    
    // $to = "info@showroom.com";
    // $subject = "New Contact Message from $name";
    // $body = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
    // $headers = "From: $email";
    // mail($to, $subject, $body, $headers);
}

?>
