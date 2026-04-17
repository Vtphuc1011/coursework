<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    // Handle delete if requested
    if (isset($_POST['id'])) {
        deleteContact($pdo, $_POST['id']);
        header('location: contact.php');
        exit();
    }

    $contacts = allContacts($pdo);
    $title = 'Manage Contact Messages';

    ob_start();
    include '../templates/admin_contacts.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';