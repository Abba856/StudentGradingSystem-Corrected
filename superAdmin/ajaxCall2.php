<?php

include('../includes/dbconnection.php');

$fid = intval($_GET['fid']);

$queryss = mysqli_query($con, "SELECT * FROM tbldepartment WHERE schoolId = $fid ORDER BY departmentName ASC");
$countt = mysqli_num_rows($queryss);

echo '<label for="select" class="form-control-label">Department</label>';
echo '<select required name="departmentId" class="custom-select form-control">';
echo '<option value="">--Select Department--</option>';

if ($countt > 0) {
    while ($row = mysqli_fetch_array($queryss)) {
        echo '<option value="'.$row['Id'].'">'.$row['departmentName'].'</option>';
    }
} else {
    echo '<option value="">No departments found</option>';
}

echo '</select>';

?>

