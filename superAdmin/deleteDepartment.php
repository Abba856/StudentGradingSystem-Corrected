<?php

include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = intval($_GET['delid']);

// Delete the department
$query = mysqli_query($con,"DELETE FROM tbldepartment WHERE Id='$delid'");

if ($query) {
    echo "<script type='text/javascript'>alert('Department deleted successfully!');</script>";
    echo "<script type='text/javascript'>document.location = 'viewDepartment.php';</script>";
} else {
    echo "<script type='text/javascript'>alert('Error deleting department!');</script>";
    echo "<script type='text/javascript'>document.location = 'viewDepartment.php';</script>";
}

?>