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
        // Mặc định lấy tên ảnh cũ từ thẻ hidden trong form
        $imageName = $_POST['oldImage'];

        // Kiểm tra nếu bạn có chọn file ảnh mới (error == 0 nghĩa là có file)
        if ($_FILES['filmImage']['error'] == 0) {
            $imageName = $_FILES['filmImage']['name'];
            move_uploaded_file($_FILES['filmImage']['tmp_name'], "../img/" . $imageName);
        }

        updateFilm($pdo, $_POST['filmid'], $_POST['filmName'], $_POST['year'], $imageName);
        header('location: films.php');
        exit();
    } else {
        // 2. Nếu chỉ là nhấn nút Edit (GET), lấy dữ liệu cũ để hiện lên Form
        $film = getFilm($pdo, $_GET['id']);
        $title = 'Edit Film Details';

        ob_start();
        include '../templates/editfilms.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing film: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
