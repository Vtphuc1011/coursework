<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

  
    if (isset($_POST['name'])) {
        addUser($pdo, $_POST['name'], $_POST['email']);
  
        header('location: users.php');
        exit(); 
    }


    $users = allUsers($pdo);
    $title = 'Manage Users';

    ob_start();
    include '../templates/admin_users.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';