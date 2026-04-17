<?php
// Start the session to access variables
session_start();

// Unset only the reviewer session variables, keep admin session intact if it exists
unset($_SESSION["Reviewer_Logged_In"]);
unset($_SESSION["Reviewer_ID"]);
unset($_SESSION["Reviewer_Name"]);

// Redirect back to the public homepage or reviews page
header("Location: reviews.php");
exit();
?>