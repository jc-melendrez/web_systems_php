<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body{
            align-items: Center;
            justify-content: center;
            display:flex;
            flex-direction: column;
            background-color: skyblue;

        }
    </style>
</head>
<body>
    <h2>Login Form</h2>
    <form method="POST" action="login.php">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label for="">Password:</label><br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">

    </form>
    
</body>
</html>

<?php
if (isset($_SESSION['error'])){
    echo "<p style='color:red'>". $_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>