<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    // 1. Xử lý khi nhấn nút "Add User" (POST)
    if (isset($_POST['name'])) {
        addUser($pdo, $_POST['name'], $_POST['email']);
        // Refresh lại chính trang này để cập nhật danh sách và tránh trùng lặp khi F5
        header('location: users.php');
        exit(); 
    }

    // 2. Lấy danh sách để hiển thị (GET)
    $users = allUsers($pdo);
    $title = 'Manage Users';

    ob_start();
    include '../templates/admin_users.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';