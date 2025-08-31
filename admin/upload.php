<?php
require_once 'config.php';
require_once 'db_utils.php';

// Check if the user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    die('{"uploaded": 0, "error": {"message": "Unauthorized access"}}');
}

if (isset($_FILES['upload']) && $_FILES['upload']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['upload']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        die('{"uploaded": 0, "error": {"message": "Invalid file type"}}');
    }
    
    // Generate unique filename
    $newname = uniqid('img_') . '.' . $ext;
    $upload_dir = 'uploads/';
    
    // Create upload directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    if (move_uploaded_file($_FILES['upload']['tmp_name'], $upload_dir . $newname)) {
        // File uploaded successfully
        $url = $rootPath . '/admin/uploads/' . $newname;
        die('{"uploaded": 1, "fileName": "' . $newname . '", "url": "' . $url . '"}');
    } else {
        die('{"uploaded": 0, "error": {"message": "Upload failed"}}');
    }
}

die('{"uploaded": 0, "error": {"message": "No file uploaded"}}');
