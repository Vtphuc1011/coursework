<?php
session_start();
// Include database connection and functions
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

// Check if the registration form has been submitted
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash the password securely using BCRYPT
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Insert the new reviewer into the user table
        $sql = 'INSERT INTO user (name, email, password_hash) VALUES (:name, :email, :password_hash)';
        query($pdo, $sql, [
            ':name' => $name,
            ':email' => $email,
            ':password_hash' => $hashedPassword
        ]);

        // Success message
        $output = '<p style="color: green; font-weight: bold; text-align: center;">Registration successful! You can now log in.</p>';
        
    } catch (PDOException $e) {
        // Handle errors, such as duplicate emails if your DB has a UNIQUE constraint
        $output = '<p style="color: red; font-weight: bold; text-align: center;">Error: That email might already be registered. Please try another.</p>';
    }
} else {
    // If the form hasn't been submitted, display the registration form
    $title = 'Sign Up for an Account';
    ob_start();
    include 'templates/register.html.php';
    $output = ob_get_clean();
}

// Include the public layout
include 'templates/layout.html.php';
?>