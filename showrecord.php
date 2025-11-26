<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Record</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #eef2f7;
        }

        /* Header */
        header {
            padding: 20px;
            background: #2a5298;
            text-align: center;
            color: white;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Navbar */
        .navbar {
            background: #1e3c72;
            padding: 12px;
            text-align: center;
        }

        .navbar ul {
            list-style: none;
        }

        .navbar ul li {
            display: inline-block;
            margin: 0 8px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: #fff;
            background: #3b7ddd;
            padding: 10px 16px;
            border-radius: 20px;
            font-size: 15px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            background: #5a95ff;
            transform: scale(1.07);
        }

        /* Search Box */
        .search-box {
            width: 450px;
            margin: 40px auto;
            background: white;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .search-box input[type="text"] {
            width: 90%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 17px;
        }

        .search-box input[type="submit"] {
            margin-top: 20px;
            padding: 12px 35px;
            background: #ffcc00;
            border: none;
            font-size: 18px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-box input[type="submit"]:hover {
            background: #ffdd44;
            transform: scale(1.05);
        }

        /* Student Info Card */
        .info-card {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.1);
            animation: fadeIn 0.7s ease;
        }

        h2 {
            margin-bottom: 15px;
            color: #1e3c72;
            text-align: center;
        }

        /* Table Styling */
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
        }

        table th {
            background: #1e3c72;
            color: white;
            padding: 12px;
            font-size: 17px;
            text-align: center;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
            text-align: center;
        }

        table tr:hover {
            background: #f1f5ff;
            text-align: center;
        }

        .no-record {
            text-align: center;
            padding: 15px;
            color: red;
            font-size: 18px;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

</head>
<body>

<header>
    ATTENDANCE MANAGEMENT SYSTEM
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

<!-- Search Student Form -->
<div class="search-box">
    <form method="POST">
        <input type="text" name="student_id" placeholder="Enter Student ID" required autofocus>
        <input type="submit" value="Search" name="submit">
    </form>
</div>

<?php

if(isset($_POST['submit']))
{
    require_once("config.php");

    $student_id = $_POST['student_id'];

    $query1 ="SELECT * FROM attendance_students WHERE id='$student_id'";
    $query2 ="SELECT * FROM attendance WHERE student_id='$student_id'";

    $execQuery1 = mysqli_query($db, $query1);
    $execQuery2 = mysqli_query($db, $query2);

    $num1=mysqli_num_rows($execQuery1);
    $num2=mysqli_num_rows($execQuery2);

    /* If student not found */
    if($num1 < 1)
    {
        echo "<p class='no-record'>⚠ No Student Found!</p>";
    }
    else 
    {
        echo '<div class="info-card">';
        echo "<h2>Student Information</h2>";
        echo "<table>";
        echo "<tr><th>Student ID</th><th>Student Name</th></tr>";

        while($row1=mysqli_fetch_assoc($execQuery1))
        {
            echo "<tr><td>{$row1['id']}</td><td>{$row1['student_name']}</td></tr>";
        }
        echo "</table></div>";
    }

    echo "<h2>Attendance Record</h2>";

    if($num2 < 1)
    {
        echo "<p class='no-record'>⚠ No Attendance Record Found!</p>";
    }
    else
    {
        echo "<table>";
        echo "<tr><th>Date</th><th>Status</th></tr>";

        while($row2=mysqli_fetch_assoc($execQuery2))
        {
            echo "<tr><td>{$row2['curr_date']}</td><td>{$row2['attendance']}</td></tr>";
        }
        echo "</table>";
    }
}
?>

</body>
</html>
