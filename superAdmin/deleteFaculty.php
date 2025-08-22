<?php

include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = intval($_GET['delid']);

// Delete the faculty
$query = mysqli_query($con,"DELETE FROM tblfaculty WHERE Id='$delid'");

if ($query) {
    echo "<script type='text/javascript'>alert('Faculty deleted successfully!');</script>";
    echo "<script type='text/javascript'>document.location = 'createFaculty.php';</script>";
} else {
    echo "<script type='text/javascript'>alert('Error deleting faculty!');</script>";
    echo "<script type='text/javascript'>document.location = 'createFaculty.php';</script>";
}

?>