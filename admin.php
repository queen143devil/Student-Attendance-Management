<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        header {
            text-align: center;
            margin-bottom: 15px;
        }

        header h1 {
            color: #fff;
            font-size: 28px;
            letter-spacing: 1px;
        }

        header h2 {
            color: #e3e3e3;
            font-size: 20px;
            margin-top: 5px;
        }

        .login-container {
            width: 350px;
            padding: 30px 25px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            text-align: center;
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-container h3 {
            color: #fff;
            font-size: 24px;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 6px;
            border: none;
            outline: none;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
        }

        input:focus {
            outline: 2px solid #ffffff;
        }

        input[type="submit"] {
            background: #ffcc00;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #ffdb4d;
            transform: scale(1.05);
        }

        .error {
            color: #ff4d4d;
            font-size: 16px;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>

<?php
include('config.php');
session_start();

$error = "";

// Check if the form is submitted
if (isset($_POST['username']) && isset($_POST['password'])) {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Create connection
    $conn = new mysqli("localhost", "root", "", "attendance_management");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Secure Login using Prepared Statement
    $sql = "SELECT * FROM admin WHERE name=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows < 1) {
        $error = "❌ Wrong Username or Password";
    } else {
        $_SESSION['admin'] = $username;
        header("location: SmartAttendanceSheet.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>

<body>

<div class="login-container">
    <header>
        <h1>Attendance Management</h1>
        <h2>Admin Login</h2>
    </header>

    <h3>Welcome Admin</h3>

    <form method="post" action="">
        <input type="text" name="username" placeholder="Admin Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
    </form>

    <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>
</div>

</body>
</html>
