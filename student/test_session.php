<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "<h2>Session Test</h2>";

// Check if matricNo is set in session
if (isset($_SESSION['matricNo'])) {
    echo "User is logged in with matricNo: " . $_SESSION['matricNo'] . "<br>";
    echo "Student Name: " . (isset($_SESSION['studentName']) ? $_SESSION['studentName'] : 'Not set') . "<br>";
} else {
    echo "User is not logged in<br>";
    echo "<a href='studentLogin.php'>Go to Login Page</a>";
}

echo "<br><h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<br><h3>Server Info:</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
?>