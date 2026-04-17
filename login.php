<?php
session_start();
$output = '';

// Include database connection and functions
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

// Check if the user has submitted the login form
if (isset($_POST['email']) && isset($_POST['password'])) {
    
    // 1. Fetch the user from the database based on the provided email
    $stmt = query($pdo, 'SELECT * FROM user WHERE email = :email', [
        ':email' => $_POST['email']
    ]);
    $user = $stmt->fetch();

    // 2. Verify if the user exists AND the password matches
    if ($user && password_verify($_POST['password'], $user['password_hash'])) {
        
        // Login successful: Set session variables to track this specific reviewer
        $_SESSION["Reviewer_Logged_In"] = true;
        $_SESSION["Reviewer_ID"] = $user['id']; // We will need this ID later for adding reviews!
        $_SESSION["Reviewer_Name"] = $user['name'];
        $_SESSION['Reviewer_Email'] = $user['email'];
        
        // Redirect to the reviews page
        header("Location: reviews.php");
        exit();
        
    } else {
        // Login failed
        $output = '<p style="color: red; font-weight: bold; text-align: center;">Invalid email or password. Please try again.</p>';
    }
}

// Set the page title and buffer the login template
$title = 'Reviewer Login';
ob_start();
include 'templates/login.html.php';
$output .= ob_get_clean();

// Include the public layout wrapper
include 'templates/layout.html.php';
?>