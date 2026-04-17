<?php
session_start();
$output = '';

// Include database connection and functions
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

// Check if the user has submitted the login form
if (isset($_POST['username']) && isset($_POST['password'])) {
    
    // 1. Fetch the user from the database based on the provided username
    $stmt = query($pdo, 'SELECT * FROM admin_users WHERE username = :username', [
        ':username' => $_POST['username']
    ]);
    $user = $stmt->fetch();

    // 2. Verify if the user exists AND the provided password matches the hashed password in the database
    if ($user && password_verify($_POST['password'], $user['password_hash'])) {
        
        // Login successful: Set session variables to authorize access
        $_SESSION["Authorised"] = "Y";
        $_SESSION["Username"] = $user['username'];
        
        // Redirect to the main admin dashboard (reviews.php)
        header("Location: reviews.php");
        exit();
        
    } else {
        // Login failed: Display a generic error message to prevent username enumeration
        $output = '<p style="color: red; font-weight: bold; text-align: center;">Invalid username or password. Please try again.</p>';
    }
}

// Set the page title and buffer the login template
$title = 'Admin Login';
ob_start();
include '../templates/admin_login.html.php';
$output .= ob_get_clean();

// Include the main admin layout wrapper
include '../templates/admin_layout.html.php';
?>