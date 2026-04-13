<?php
include "config.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (username, email, password)
    VALUES ('$username', '$email', '$password')");

    header("Location: login.php");
}
?>

<h2>Register</h2>

<form method="POST">
    <input name="username" placeholder="Username" required><br>
    <input name="email" placeholder="Email" required><br>
    <input name="password" type="password" placeholder="Password" required><br>
    <button name="register">Register</button>
</form>

<a href="login.php">Login</a>