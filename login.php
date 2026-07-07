<?php
session_start();
include 'config.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password']))
    {
        $_SESSION['username'] = $username;
        header("Location: index.php");
    }
    else
    {
        echo "Invalid Username or Password!";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="login" value="Login">
</form>

<a href="register.php">Register Here</a>