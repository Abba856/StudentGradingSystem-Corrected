<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['matricNo'])) {
    // Redirect to login page if not logged in
    header("Location: studentLogin.php");
    exit();
}

// Set matricNo from session
$matricNo = $_SESSION['matricNo'];

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>