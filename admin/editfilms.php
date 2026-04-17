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
        
        $imageName = $_POST['oldImage'];

        
        if ($_FILES['filmImage']['error'] == 0) {
            $imageName = $_FILES['filmImage']['name'];
            move_uploaded_file($_FILES['filmImage']['tmp_name'], "../img/" . $imageName);
        }

        updateFilm($pdo, $_POST['filmid'], $_POST['filmName'], $_POST['year'], $imageName);
        header('location: films.php');
        exit();
    } else {
       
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
