<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Validate input
$required_fields = ['studentName', 'studentEmail', 'studentPhone', 'courseInterest'];
$input = [];
$errors = [];

foreach ($required_fields as $field) {
    $input[$field] = $_POST[$field] ?? '';
    if (empty($input[$field])) {
        $errors[$field] = 'This field is required';
    }
}

// Validate email
if (!filter_var($input['studentEmail'], FILTER_VALIDATE_EMAIL)) {
    $errors['studentEmail'] = 'Invalid email format';
}

// Validate phone (basic validation for Indian numbers)
if (!preg_match('/^[6-9]\d{9}$/', preg_replace('/[^0-9]/', '', $input['studentPhone']))) {
    $errors['studentPhone'] = 'Invalid phone number';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['errors' => $errors]);
    exit;
}

try {
    // Save to database
    $stmt = $pdo->prepare("
        INSERT INTO brochure_requests 
        (full_name, email, phone, course, brochure_type, ip_address, download_timestamp) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $input['studentName'],
        $input['studentEmail'],
        $input['studentPhone'],
        $input['courseInterest'],
        $input['courseInterest'] . '_brochure',
        $_SERVER['REMOTE_ADDR']
    ]);

    // Get brochure URL from config
    $brochure_url = $courses[$input['courseInterest']]['brochure_url'] ?? '';
    
    if (empty($brochure_url)) {
        throw new Exception('Brochure not found');
    }

    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your interest! Your download will begin shortly.',
        'brochure_url' => $brochure_url
    ]);

} catch (Exception $e) {
    error_log("Brochure download error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => 'An error occurred while processing your request. Please try again later.'
    ]);
}
?>
