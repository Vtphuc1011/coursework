<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    // 1. Xử lý cập nhật thông tin (POST)
    if (isset($_POST['name'])) {
        updateUser($pdo, $_POST['userid'], $_POST['name'], $_POST['email']);
        
        // Quay về trang quản lý User
        header('location: users.php');
        exit();
    } else {
        // 2. Lấy thông tin User hiện tại (GET)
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