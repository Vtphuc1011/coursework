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
        updateUser($pdo, $_POST['userid'], $_POST['name'], $_POST['email']);
        
     
        header('location: users.php');
        exit();
    } else {
      
        $user = getUser($pdo, $_GET['id']); 
        $title = 'Edit User Profile';

        ob_start();
        include '../templates/editusers.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing user: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';