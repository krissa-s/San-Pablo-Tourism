<?php
session_start();

// Check if the user is NOT logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page
    header("Location: admin_login.php");
    exit();
}
// If logged in, the script continues execution.
?>