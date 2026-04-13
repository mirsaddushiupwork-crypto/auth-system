<?php
session_start();

// nëse user është i loguar, shko direkt në dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Auth System</title>
    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            text-align: center;
            padding-top: 100px;
        }

        a {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background: #38bdf8;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>Welcome 👋</h1>

<a href="register.php">Register</a>
<a href="login.php">Login</a>

</body>
</html>