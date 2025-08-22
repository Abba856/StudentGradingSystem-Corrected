<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
include('includes/dbconnection.php');

echo "<h2>Database Connection Test</h2>";

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
echo "Connected successfully to database: " . $con->host_info . "<br>";

// Check if database exists
$db_result = $con->query("SHOW DATABASES LIKE 'resultgrading'");
if ($db_result->num_rows > 0) {
    echo "Database 'resultgrading' exists<br>";
    
    // Select the database
    $con->select_db("resultgrading");
    
    // Check if tblstudent table exists
    $table_result = $con->query("SHOW TABLES LIKE 'tblstudent'");
    if ($table_result->num_rows > 0) {
        echo "Table 'tblstudent' exists<br>";
        
        // Check if there are any students
        $student_result = $con->query("SELECT COUNT(*) as count FROM tblstudent");
        if ($student_result) {
            $row = $student_result->fetch_assoc();
            echo "Number of students in table: " . $row['count'] . "<br>";
        }
    } else {
        echo "Table 'tblstudent' does not exist<br>";
    }
} else {
    echo "Database 'resultgrading' does not exist<br>";
}

echo "<br><a href='studentLogin.php'>Go to Login Page</a>";
?>