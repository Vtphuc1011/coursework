<?php
// Always start the session first
session_start();

// SECURITY CHECK: If the user is NOT logged in, kick them back to the login page
if (!isset($_SESSION['Reviewer_Logged_In']) || $_SESSION['Reviewer_Logged_In'] !== true) {
    header("Location: login.php");
    exit();
}

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

// Check if the form was submitted
if (isset($_POST['reviewtext'])) {
    
    // Grab data from the form
    $reviewtext = $_POST['reviewtext'];
    $filmid = $_POST['filmid'];
    
    // MAGICAL PART: Get the user ID directly from the session, NOT from a dropdown!
    $userid = $_SESSION['Reviewer_ID']; 

    // Server-side validation
    if (empty($reviewtext) || empty($filmid)) {
        $output = '<p style="color: red; text-align: center;">Error: Please write a review and select a film.</p>';
    } else {
        // Add the review to the database
        addReview($pdo, $reviewtext, $userid, $filmid);
        
        // Redirect back to the public reviews page after successful submission
        header('location: reviews.php');
        exit();
    }
}

// Fetch only the films for the film dropdown menu (No user dropdown needed!)
$films = allFilms($pdo);
$title = 'Write a Review';

// Load the template
ob_start();
include 'templates/addreview_public.html.php';
if (isset($output)) {
    $output .= ob_get_clean();
} else {
    $output = ob_get_clean();
}

// Include the public layout
include 'templates/layout.html.php';
?>