<?php
session_start();
try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    if (isset($_POST['message'])) {
        addContact($pdo, $_POST['name'], $_POST['email'], $_POST['message']);
        $output = 'Thank you for your message! We will get back to you soon.';
    } else {
        $title = 'Contact Us';
        ob_start();
        include 'templates/contacts.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';