<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php'; 

    $reviews = allReviews($pdo); // Gọi hàm từ thư viện
    $totalReviews = totalReviews($pdo); 
    $title = 'Review Management (Admin)';

    ob_start();
    include '../templates/admin_reviews.html.php'; // Dùng template CÓ nút Sửa/Xóa
    $output = ob_get_clean();
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';