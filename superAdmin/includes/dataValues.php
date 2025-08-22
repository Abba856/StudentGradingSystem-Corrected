<?php 
error_reporting(0);

//Log on to codeastro.com for more projects!
//-------------------------SUPER ADMINISTRATOR

$admin=mysqli_query($con,"select * from tbladmin where adminTypeId = '2'");
$countAdmin=mysqli_num_rows($admin);

$staffQuery=mysqli_query($con,"select * from tblstaff"); //staff
$countAllStaff = mysqli_num_rows($staffQuery);

$departmentQuery=mysqli_query($con,"select * from tbldepartment"); //department
$countDepartment = mysqli_num_rows($departmentQuery);

$schoolQuery=mysqli_query($con,"select * from tblschool"); //school
$countSchool = mysqli_num_rows($schoolQuery);

$facultyQuery=mysqli_query($con,"select * from tblfaculty"); //faculty
$countFaculty = mysqli_num_rows($facultyQuery);

$studentQuery=mysqli_query($con,"select * from tblstudent"); //student
$countAllStudent = mysqli_num_rows($studentQuery);

$courseQuery=mysqli_query($con,"select * from tblcourse"); //courses
$countAllCourses = mysqli_num_rows($courseQuery);

$courseSession=mysqli_query($con,"select * from tblsession"); //courses
$countAllSession = mysqli_num_rows($courseSession);

$resultComputed=mysqli_query($con,"select * from tblfinalresult"); //courses
$countAllComputed = mysqli_num_rows($resultComputed);

$levelQue=mysqli_query($con,"select * from tbllevel"); //courses
$countAllLevel = mysqli_num_rows($levelQue);

$semesterQue=mysqli_query($con,"select * from tblsemester"); //courses
$countAllSemester = mysqli_num_rows($semesterQue);

$distinctno=mysqli_query($con,"SELECT * from tblfinalresult WHERE classOfDiploma = 'Distinction'"); //dist. no
$countAllDist = mysqli_num_rows($distinctno);

$uppercred=mysqli_query($con,"SELECT * from tblfinalresult WHERE classOfDiploma = 'Upper Credit'"); //upper cred
$countAllUpc = mysqli_num_rows($uppercred);

$lowercred=mysqli_query($con,"SELECT * from tblfinalresult WHERE classOfDiploma = 'Lower Credit'"); //lower cred
$countAlllc = mysqli_num_rows($lowercred);

$justpass=mysqli_query($con,"SELECT * from tblfinalresult WHERE classOfDiploma = 'Pass'"); //just passed
$countAlljp = mysqli_num_rows($justpass);

$failed=mysqli_query($con,"SELECT * from tblfinalresult WHERE classOfDiploma = 'Fail'"); //failed numbers
$countAllf = mysqli_num_rows($failed);

//Log on to codeastro.com for more projects!
?>