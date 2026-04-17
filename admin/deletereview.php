<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    deleteReview($pdo, $_POST['id']);
    header('location: reviews.php');
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete review: ' . $e->getMessage();
    include '../templates/admin_layout.html.php';
}