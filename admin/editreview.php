<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    if (isset($_POST['reviewtext'])) {
        updateReview($pdo, $_GET['id'], $_POST['reviewtext']);
        header('location: reviews.php');

    } else {
        $review = getReview($pdo, $_GET['id']); 
        $title = 'Edit movie review';

        ob_start();
        include '../templates/editreview.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing review: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';