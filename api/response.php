<?php
/**
 * API Response Helper
 * Standardized API responses
 * 
 * @author Vehicle Showroom Team
 * @version 1.0
 */

/**
 * Send JSON response
 * @param bool $success - Success status
 * @param string $message - Response message
 * @param array $data - Additional data
 * @param int $statusCode - HTTP status code
 */
function sendResponse($success, $message = '', $data = [], $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if (!empty($data)) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Send success response
 * @param string $message - Success message
 * @param array $data - Additional data
 */
function sendSuccess($message = 'Operation successful', $data = []) {
    sendResponse(true, $message, $data, 200);
}

/**
 * Send error response
 * @param string $message - Error message
 * @param int $statusCode - HTTP status code
 */
function sendError($message = 'An error occurred', $statusCode = 400) {
    sendResponse(false, $message, [], $statusCode);
}

/**
 * Send validation error response
 * @param string $field - Field name
 * @param string $message - Error message
 */
function sendValidationError($field, $message) {
    sendResponse(false, 'Validation error', [
        'field' => $field,
        'message' => $message
    ], 422);
}

?>
