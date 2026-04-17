<?php
session_start();
if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login.php");
    exit();
}

try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

   if (isset($_POST['filmName'])) {
    // 1. Lấy thông tin file ảnh
    $imageName = $_FILES['filmImage']['name'];
    $tempPath = $_FILES['filmImage']['tmp_name'];
    
    // 2. Đường dẫn lưu (Lùi 1 cấp để vào folder img ở gốc)
    $targetPath = "../img/" . basename($imageName);

    // 3. Chỉ khi upload thành công mới lưu vào Database
    if (move_uploaded_file($tempPath, $targetPath)) {
        addFilm($pdo, $_POST['filmName'], $_POST['year'], $imageName);
        header('location: films.php');
        exit();
    } else {
        $output = "Error: Could not upload the image. Check if 'img' folder exists.";
    }
}

    // 2. Lấy danh sách để hiển thị (GET)
    $films = allFilms($pdo);
    $title = 'Manage Films';

    ob_start();
    include '../templates/admin_films.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';