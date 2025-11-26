<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management</title>

    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    <style>
        body {
            margin: 0;
            background: #f2f4f7;
            font-family: "Poppins", sans-serif;
        }

        header {
            background: #2a5298;
            padding: 15px;
            text-align: center;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Navbar Menu */
        .navbar {
            background: #1e3c72;
            padding: 12px 0;
            text-align: center;
        }

        .navbar ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .navbar ul li {
            display: inline-block;
            margin: 0 10px;
        }

        .navbar ul li a {
            color: #fff;
            padding: 10px 18px;
            text-decoration: none;
            font-size: 16px;
            background: #3b7ddd;
            border-radius: 25px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            background: #5a95ff;
            transform: scale(1.05);
        }

        /* Table Design */
        table {
            margin: 40px auto;
            width: 85%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th {
            background: #1e3c72;
            color: white;
            padding: 12px;
            font-size: 18px;
        }

        td {
            padding: 15px;
            text-align: center;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background: #f6f8fc;
        }

        /* Status Checkbox Styling */
        .status-btn {
            width: 22px;
            height: 22px;
            cursor: pointer;
            transform: scale(1.3);
        }

        /* Submit Button */
        input[type="submit"] {
            margin: 20px auto;
            width: 200px;
            padding: 12px;
            background: #ffcc00;
            border: none;
            font-size: 18px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #ffdd44;
            transform: scale(1.05);
        }

        .today-row td {
            background: #eaf0ff;
            font-weight: bold;
        }
    </style>

    <!-- Checkbox Logic Script -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".status").forEach(function(box){
            box.addEventListener("change", function(){
                let id = this.dataset.id;
                document.querySelectorAll('.status[data-id="'+id+'"]').forEach(function(other){
                    if (other !== box) other.checked = false;
                });
            });
        });
    });
    </script>
</head>

<body>

<header>
    <h1>ATTENDANCE MANAGEMENT SYSTEM</h1>
</header>

<div class="navbar">
    <ul>
        <li><a href="addAttendance.php">ATTENDANCE</a></li>
        <li><a href="SmartAttendanceSheet.php">ATTENDANCE SHEET</a></li>
        <li><a href="addingStudents.php">ADD STUDENTS</a></li>
        <li><a href="showrecord.php">SHOW RECORD</a></li>
        <li><a href="logout.php">LOGOUT</a></li>
    </ul>
</div>


<!-- Attendance Table -->
<table border="0">
<form method="POST">

<tr>
    <th>Student Name</th>
    <th>P</th>
    <th>A</th>
    <th>L</th>
    <th>H</th>
</tr>

<?php
require_once("config.php");
$fetchingStudents = mysqli_query($db, "SELECT * FROM attendance_students") OR die(mysqli_error($db));
while($data = mysqli_fetch_assoc($fetchingStudents))
{
    $student_name = $data['student_name'];
    $student_id = $data['id'];
?>
<tr>
    <td><?php echo $student_name; ?></td>

    <td><input type="checkbox" class="status status-btn" data-id="<?php echo $student_id; ?>" name="studentPresent[]" value="<?php echo $student_id; ?>"></td>

    <td><input type="checkbox" class="status status-btn" data-id="<?php echo $student_id; ?>" name="studentAbsent[]" value="<?php echo $student_id; ?>"></td>

    <td><input type="checkbox" class="status status-btn" data-id="<?php echo $student_id; ?>" name="studentLeave[]" value="<?php echo $student_id; ?>"></td>

    <td><input type="checkbox" class="status status-btn" data-id="<?php echo $student_id; ?>" name="studentHoliday[]" value="<?php echo $student_id; ?>"></td>
</tr>

<?php } ?>

<?php $date = date("Y-m-d"); ?>

<tr class="today-row">
    <td>Today</td>
    <td colspan="4"><?php echo $date; ?>
        <input type="date" name="selected_date" hidden>
    </td>
</tr>

<tr>
    <td colspan="5">
        <input type="submit" name="addAttendanceBTN" value="Submit Attendance">
    </td>
</tr>

</form>
</table>


<?php 
// SAME YOUR PHP LOGIC — unchanged
if(isset($_POST['addAttendanceBTN']))
{
    date_default_timezone_set("Asia/Karachi");

    if($_POST['selected_date'] == NULL)
    {
        $selected_date = date("Y-m-d");
    } else {
        $selected_date = $_POST['selected_date'];
    }

    $attendance_month = date("M", strtotime($selected_date));
    $attendance_year = date("Y", strtotime($selected_date));

    if(isset($_POST['studentPresent']))
    {
        $studentPresent = $_POST['studentPresent'];
        $attendance = "P";

        foreach($studentPresent as $atd)
        {
            mysqli_query($db, "INSERT INTO attendance(student_id, curr_date, attendance_month, attendance_year, attendance) 
            VALUES('$atd', '$selected_date', '$attendance_month', '$attendance_year', '$attendance')") OR die(mysqli_error($db));
        }
    }

    if(isset($_POST['studentAbsent']))
    {
        $studentAbsent = $_POST['studentAbsent'];
        $attendance = "A";

        foreach($studentAbsent as $atd)
        {
            mysqli_query($db, "INSERT INTO attendance(student_id, curr_date, attendance_month, attendance_year, attendance) 
            VALUES('$atd', '$selected_date', '$attendance_month', '$attendance_year', '$attendance')") OR die(mysqli_error($db));
        }
    }

    if(isset($_POST['studentLeave']))
    {
        $studentLeave = $_POST['studentLeave'];
        $attendance = "L";

        foreach($studentLeave as $atd)
        {
            mysqli_query($db, "INSERT INTO attendance(student_id, curr_date, attendance_month, attendance_year, attendance) 
            VALUES('$atd', '$selected_date', '$attendance_month', '$attendance_year', '$attendance')") OR die(mysqli_error($db));
        }
    }

    if(isset($_POST['studentHoliday']))
    {
        $studentHoliday = $_POST['studentHoliday'];
        $attendance = "H";

        foreach($studentHoliday as $atd)
        {
            mysqli_query($db, "INSERT INTO attendance(student_id, curr_date, attendance_month, attendance_year, attendance) 
            VALUES('$atd', '$selected_date', '$attendance_month', '$attendance_year', '$attendance')") OR die(mysqli_error($db));
        }
    }

    echo "<script>alert('Attendance added successfully!');</script>";
}
?>
</body>
</html>
