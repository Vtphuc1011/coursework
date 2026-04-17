<?php
// Always start the session first
session_start();

try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    // Check if the user has submitted a search query via the GET method
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        // Fetch filtered reviews based on the search term
        $reviews = searchReviews($pdo, $_GET['search']);
    } else {
        // If no search is performed, load all reviews normally
        $reviews = allReviews($pdo);
    }

    $totalReviews = totalReviews($pdo);
    $title = 'Film Reviews';

    ob_start();
    include 'templates/reviews.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>