<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $users = allUsers($pdo);
    $films = allFilms($pdo);
    $title = 'Add a new review';

    if (isset($_POST['reviewtext'])) {
        
        if (empty($_POST['reviewtext']) || empty($_POST['userid']) || empty($_POST['filmid'])) {
            $output = '<p style="color: red;">Error: Please write a review and select both a user and a film.</p>';
        } else {
            addReview($pdo, $_POST['reviewtext'], $_POST['userid'], $_POST['filmid']);
            header('location: reviews.php');
            exit();
        }
    }

    ob_start();
    include '../templates/addreview.html.php';
    
    if (isset($output)) {
        $output .= ob_get_clean();
    } else {
        $output = ob_get_clean();
    }

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';