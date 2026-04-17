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
 
    $imageName = $_FILES['filmImage']['name'];
    $tempPath = $_FILES['filmImage']['tmp_name'];
    
  
    $targetPath = "../img/" . basename($imageName);


    if (move_uploaded_file($tempPath, $targetPath)) {
        addFilm($pdo, $_POST['filmName'], $_POST['year'], $imageName);
        header('location: films.php');
        exit();
    } else {
        $output = "Error: Could not upload the image. Check if 'img' folder exists.";
    }
}

  
    $films = allFilms($pdo);
    $title = 'Manage Films';

    ob_start();
    include '../templates/admin_films.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';