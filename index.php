<?php
session_start();

// Redirect user to login page if NOT logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Management System</title>
</head>
<body>

<h1>Welcome Admin</h1>

<ul>
    <li><a href="addAttendance.php">Mark Attendance</a></li>
    <li><a href="SmartAttendanceSheet.php">Attendance Sheet</a></li>
    <li><a href="addingStudents.php">Add Students</a></li>
    <li><a href="showrecord.php">Show Record</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
