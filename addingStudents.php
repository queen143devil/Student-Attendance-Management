<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Students</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #f0f3f7;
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

        /* Add Student Form */
        .add-box {
            width: 400px;
            margin: 50px auto;
            padding: 30px 25px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            text-align: center;
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .add-box input[type="text"] {
            width: 90%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 17px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .add-box input[type="text"]:focus {
            border-color: #3b7ddd;
            outline: none;
        }

        .add-box input[type="submit"] {
            padding: 12px;
            width: 60%;
            border: none;
            background: #ffcc00;
            font-size: 18px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .add-box input[type="submit"]:hover {
            background: #ffdd44;
            transform: scale(1.05);
        }

        .success {
            margin-top: 20px;
            color: green;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body>

<header>ATTENDANCE MANAGEMENT SYSTEM</header>

<div class="navbar">
    <ul>
        <li><a href="addAttendance.php">ATTENDANCE</a></li>
        <li><a href="SmartAttendanceSheet.php">ATTENDANCE SHEET</a></li>
        <li><a href="addingStudents.php">ADD STUDENTS</a></li>
        <li><a href="showrecord.php">SHOW RECORD</a></li>
        <li><a href="logout.php">LOGOUT</a></li>
    </ul>
</div>

<div class="add-box">
    <h2 style="margin-bottom: 15px; color:#1e3c72;">Add New Student</h2>

    <form method="POST">
        <input type="text" name="student_name" placeholder="Enter Student Name" required autofocus />
        <input type="submit" value="Add Student" name="submit">
    </form>

    <?php 
    if(isset($_POST['submit']))
    {
        require_once("config.php");
        $student_name = $_POST['student_name'];

        $query = "INSERT INTO attendance_students(student_name) VALUE('$student_name')";
        $execQuery = mysqli_query($db, $query) or die(mysqli_error($db));

        echo "<p class='success'>✔ Student Added Successfully!</p>";
    }
    ?>
</div>

</body>
</html>
