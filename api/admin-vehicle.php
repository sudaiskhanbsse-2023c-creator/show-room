<?php
/**
 * Admin Vehicle API
 * Handles add, edit, delete, and mark sold operations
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

$action = isset($_POST['action']) ? sanitize($_POST['action']) : '';

try {
    switch ($action) {
        case 'add':
            handleAddVehicle();
            break;
        case 'delete':
            handleDeleteVehicle();
            break;
        case 'mark_sold':
            handleMarkSold();
            break;
        case 'edit':
            handleEditVehicle();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

/**
 * Handle adding a new vehicle
 */
function handleAddVehicle() {
    global $conn;
    
    // Validate vehicle limit
    if (isVehicleLimitReached()) {
        throw new Exception("Maximum vehicle limit reached. Current limit: " . MAX_VEHICLES);
    }
    
    // Validate required fields
    $required = ['name', 'brand', 'model_year', 'mileage', 'fuel_type', 'transmission', 'demand_price'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    // Validate image
    if (empty($_FILES['image']['tmp_name'])) {
        throw new Exception("Vehicle image is required");
    }
    
    // Process image upload
    $imagePath = uploadVehicleImage($_FILES['image']);
    
    // Sanitize inputs
    $name = sanitize($_POST['name']);
    $brand = sanitize($_POST['brand']);
    $model_year = intval($_POST['model_year']);
    $mileage = intval($_POST['mileage']);
    $fuel_type = sanitize($_POST['fuel_type']);
    $transmission = sanitize($_POST['transmission']);
    $demand_price = floatval($_POST['demand_price']);
    $description = sanitize($_POST['description'] ?? '');
    
    // Validate values
    if ($model_year < 1990 || $model_year > date('Y') + 1) {
        throw new Exception("Invalid model year");
    }
    
    if ($mileage < 0) {
        throw new Exception("Invalid mileage");
    }
    
    if ($demand_price <= 0) {
        throw new Exception("Invalid demand price");
    }
    
    // Insert into database
    $query = "INSERT INTO vehicles 
              (name, brand, model_year, mileage, fuel_type, transmission, demand_price, description, image, status, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', NOW())";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ssiissds", $name, $brand, $model_year, $mileage, $fuel_type, $transmission, $demand_price, $description, $imagePath);
    
    if (!$stmt->execute()) {
        // Delete uploaded image if insert fails
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        throw new Exception("Failed to add vehicle: " . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity
    logActivity('VEHICLE_ADDED', "Vehicle: $name ($brand $model_year)");
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehicle added successfully!',
        'vehicle_id' => $conn->insert_id
    ]);
}

/**
 * Handle deleting a vehicle
 */
function handleDeleteVehicle() {
    global $conn;
    
    $vehicleId = intval($_POST['id'] ?? 0);
    
    if ($vehicleId <= 0) {
        throw new Exception("Invalid vehicle ID");
    }
    
    // Get vehicle details for image deletion
    $query = "SELECT id, name, image FROM vehicles WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $vehicleId);
    $stmt->execute();
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();
    $stmt->close();
    
    if (!$vehicle) {
        throw new Exception("Vehicle not found");
    }
    
    // Delete image file
    if (!empty($vehicle['image']) && file_exists($vehicle['image'])) {
        unlink($vehicle['image']);
    }
    
    // Delete from database
    $query = "DELETE FROM vehicles WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $vehicleId);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to delete vehicle: " . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity
    logActivity('VEHICLE_DELETED', "Vehicle ID: $vehicleId - " . $vehicle['name']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehicle deleted successfully!'
    ]);
}

/**
 * Handle marking vehicle as sold
 */
function handleMarkSold() {
    global $conn;
    
    $vehicleId = intval($_POST['id'] ?? 0);
    $soldPrice = floatval($_POST['sold_price'] ?? 0);
    
    if ($vehicleId <= 0) {
        throw new Exception("Invalid vehicle ID");
    }
    
    if ($soldPrice <= 0) {
        throw new Exception("Invalid sold price");
    }
    
    // Get vehicle details
    $query = "SELECT id, name, demand_price FROM vehicles WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $vehicleId);
    $stmt->execute();
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();
    $stmt->close();
    
    if (!$vehicle) {
        throw new Exception("Vehicle not found");
    }
    
    // Update vehicle status
    $query = "UPDATE vehicles SET status = 'sold', sold_price = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("di", $soldPrice, $vehicleId);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update vehicle: " . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity
    logActivity('VEHICLE_MARKED_SOLD', "Vehicle ID: $vehicleId - Sold Price: PKR " . number_format($soldPrice));
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehicle marked as sold successfully!',
        'sold_price' => $soldPrice
    ]);
}

/**
 * Handle editing a vehicle
 */
function handleEditVehicle() {
    global $conn;
    
    $vehicleId = intval($_POST['id'] ?? 0);
    
    if ($vehicleId <= 0) {
        throw new Exception("Invalid vehicle ID");
    }
    
    // Validate required fields if provided
    $updateFields = [];
    $types = '';
    $values = [];
    
    if (!empty($_POST['name'])) {
        $updateFields[] = "name = ?";
        $types .= 's';
        $values[] = sanitize($_POST['name']);
    }
    
    if (!empty($_POST['demand_price'])) {
        $updateFields[] = "demand_price = ?";
        $types .= 'd';
        $values[] = floatval($_POST['demand_price']);
    }
    
    if (!empty($_POST['description'])) {
        $updateFields[] = "description = ?";
        $types .= 's';
        $values[] = sanitize($_POST['description']);
    }
    
    // Handle image upload if provided
    if (!empty($_FILES['image']['tmp_name'])) {
        // Get old image for deletion
        $query = "SELECT image FROM vehicles WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $vehicleId);
        $stmt->execute();
        $result = $stmt->get_result();
        $vehicle = $result->fetch_assoc();
        $stmt->close();
        
        // Upload new image
        $imagePath = uploadVehicleImage($_FILES['image']);
        
        // Delete old image
        if (!empty($vehicle['image']) && file_exists($vehicle['image'])) {
            unlink($vehicle['image']);
        }
        
        $updateFields[] = "image = ?";
        $types .= 's';
        $values[] = $imagePath;
    }
    
    if (empty($updateFields)) {
        throw new Exception("No fields to update");
    }
    
    $types .= 'i';
    $values[] = $vehicleId;
    
    $query = "UPDATE vehicles SET " . implode(', ', $updateFields) . ", updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    $stmt->bind_param($types, ...$values);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update vehicle: " . $stmt->error);
    }
    
    $stmt->close();
    
    // Log activity
    logActivity('VEHICLE_EDITED', "Vehicle ID: $vehicleId");
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehicle updated successfully!'
    ]);
}

/**
 * Upload vehicle image
 * @param array $file - $_FILES array element
 * @return string - Path to uploaded image
 */
function uploadVehicleImage($file) {
    // Validate file
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception("File size exceeds 5MB limit");
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_FORMATS)) {
        throw new Exception("Invalid file format. Allowed: " . implode(', ', ALLOWED_FORMATS));
    }
    
    // Create uploads directory if it doesn't exist
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Generate unique filename
    $filename = 'vehicle_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $filepath = UPLOAD_DIR . $filename;
    
    // Validate image
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $validMimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime, $validMimes)) {
        throw new Exception("Invalid image file");
    }
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception("Failed to upload image");
    }
    
    // Return relative path for web access
    return 'uploads/' . $filename;
}

?>
