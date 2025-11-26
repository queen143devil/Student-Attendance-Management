<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Sheet</title>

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
        background: #1e3c72;
        padding: 25px;
        text-align: center;
        color: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    header h1 {
        font-size: 32px;
        margin-bottom: 5px;
    }

    header h3 {
        font-size: 20px;
        opacity: 0.9;
    }

    /* Navbar */
    ul {
        list-style: none;
        text-align: center;
        background: linear-gradient(90deg, #2a5298, #1e3c72);
        padding: 15px;
    }

    ul li {
        display: inline-block;
        margin: 0 8px;
    }

    ul li a {
        text-decoration: none;
        color: white;
        background: #3b7ddd;
        padding: 10px 16px;
        border-radius: 20px;
        transition: 0.3s;
    }

    ul li a:hover {
        background: #5a95ff;
        transform: scale(1.07);
    }

    /* Table container */
    .table-container {
        width: 95%;
        margin: 30px auto;
        overflow-x: auto;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
    }

    table {
        border-collapse: collapse;
        width: 100%;
        min-width: 1200px;
    }

    table th {
        background: #1e3c72;
        color: white;
        padding: 10px;
        font-size: 15px;
        border: 1px solid #ccc;
    }

    table td {
        padding: 8px;
        text-align: center;
        font-size: 14px;
        border: 1px solid #ccc;
    }

    /* Attendance Colors */
    .present {
        background: #0066ff;
        color: white;
    }
    .absent {
        background: #ff3333;
        color: white;
    }
    .holiday {
        background: #000;
        color: white;
    }
    .leave {
        background: #009933;
        color: white;
    }
</style>

</head>

<body>

<header>
    <h1>ATTENDANCE MANAGEMENT SYSTEM</h1>
    <h3>STUDENT ATTENDANCE OF MONTH: <u><?php echo strtoupper(date("F")); ?></u></h3>
</header>

<ul>
    <li><a href="addAttendance.php">ATTENDANCE</a></li>
    <li><a href="SmartAttendanceSheet.php">ATTENDANCE SHEET</a></li>
    <li><a href="addingStudents.php">ADD STUDENTS</a></li>
    <li><a href="showrecord.php">SHOW RECORD</a></li>
    <li><a href="logout.php">LOGOUT</a></li>
</ul>

<?php 
    require_once("config.php");

    $firstDayOfMonth = date("1-m-Y");
    $totalDaysInMonth = date("t", strtotime($firstDayOfMonth));

    $fetchingStudents = mysqli_query($db, "SELECT * FROM attendance_students") 
        OR die(mysqli_error($db));

    $totalNumberOfStudents = mysqli_num_rows($fetchingStudents);

    $studentsNamesArray = [];
    $studentsIDsArray = [];
    
    while($students = mysqli_fetch_assoc($fetchingStudents))
    {
        $studentsNamesArray[] = $students['student_name'];
        $studentsIDsArray[] = $students['id'];
    }
?>

<div class="table-container">
<table>
<?php 
    $counter = 0;

    for($i = 1; $i <= $totalNumberOfStudents + 2; $i++)
    {
        if($i == 1)
        {
            echo "<tr>";
            echo "<th rowspan='2'>Student ID</th>";
            echo "<th rowspan='2'>Student Name</th>";

            for($j = 1; $j <= $totalDaysInMonth; $j++)
            {
                echo "<th>$j</th>";
            }
            echo "</tr>";
        }
        else if($i == 2)
        {
            echo "<tr>";
            for($j = 0; $j < $totalDaysInMonth; $j++)
            {
                echo "<th>" . date("D", strtotime("+$j days", strtotime($firstDayOfMonth))) . "</th>";
            }
            echo "</tr>";
        }
        else 
        {
            echo "<tr>";
            echo "<td>" . $studentsIDsArray[$counter] . "</td>";
            echo "<td>" . $studentsNamesArray[$counter] . "</td>";

            for($j = 1; $j <= $totalDaysInMonth; $j++)
            {
                $dateOfAttendance = date("Y-m-$j");

                $fetchingStudentsAttendance = mysqli_query(
                    $db,
                    "SELECT attendance FROM attendance 
                     WHERE student_id = '". $studentsIDsArray[$counter] ."' 
                     AND curr_date = '". $dateOfAttendance ."'"
                ) OR die(mysqli_error($db));

                if(mysqli_num_rows($fetchingStudentsAttendance) > 0)
                {
                    $studentAttendance = mysqli_fetch_assoc($fetchingStudentsAttendance);

                    $status = $studentAttendance['attendance'];

                    if($status == "P") echo "<td class='present'>P</td>";
                    else if($status == "A") echo "<td class='absent'>A</td>";
                    else if($status == "H") echo "<td class='holiday'>H</td>";
                    else if($status == "L") echo "<td class='leave'>L</td>";
                }
                else 
                {
                    echo "<td></td>";
                }
            }

            echo "</tr>";
            $counter++;
        }
    }
?>
</table>
</div>

</body>
</html>
