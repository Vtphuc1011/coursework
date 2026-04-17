<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    deleteFilm($pdo, $_POST['id']);
    header('location: films.php');
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete film: ' . $e->getMessage();
    include '../templates/admin_layout.html.php';
}