<?php

include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = intval($_GET['delid']);

$query = mysqli_query($con,"DELETE FROM tblschool WHERE Id='$delid'");

if ($query) {
    echo "<script type='text/javascript'>alert('School deleted successfully!');</script>";
    echo "<script type='text/javascript'>document.location = 'createSchool.php';</script>";
} else {
    echo "<script type='text/javascript'>alert('Error deleting school!');</script>";
    echo "<script type='text/javascript'>document.location = 'createSchool.php';</script>";
}

?>