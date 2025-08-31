<?php
/**
 * Authentication functions for Sunrise Edu Hub Admin Panel
 */

// Don't start session here, as it's already started in index.php
require_once __DIR__ . '/config.php';

/**
 * Attempts to log in a user with the provided credentials
 * 
 * @param string $username Username
 * @param string $password Password
 * @return bool True if login is successful, false otherwise
 */
function login($username, $password) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // For testing purposes - if username is admin and password is 1234
        if ($username === 'admin' && $password === '1234') {
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $username;
            $stmt->close();
            $conn->close();
            return true;
        }
        
        // For production use - verify password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $username;
            $stmt->close();
            $conn->close();
            return true;
        }
    }
    
    $stmt->close();
    $conn->close();
    return false;
}

/**
 * Logs out the current user
 */
function logout() {
    // Unset all session variables
    $_SESSION = [];
    
    // Destroy the session
    session_destroy();
}

/**
 * Checks if the current user is authenticated
 * If not, redirects to the login page
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('index.php?page=login', 'Please log in to access the admin panel', 'warning');
    }
}
?>