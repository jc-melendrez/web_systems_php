<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - EasyRentals</title>

<style>
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef2f5;
    font-family: 'Segoe UI', sans-serif;
}

/* Card */
.login-container {
    background: #fff;
    width: 380px;
    padding: 40px 35px;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    text-align: center;
}

.login-container h2 {
    margin: 0 0 25px;
    font-size: 28px;
    font-weight: 700;
    color: #1f2d3d;
}

/* Label */
.login-container label {
    display: block;
    text-align: left;
    font-size: 15px;
    margin-bottom: 6px;
    color: #1f2d3d;
    font-weight: 600;
}

/* Input */
.login-container input[type="text"],
.login-container input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    border: 1px solid #d0d7de;
    background: #f9fbfd;
    border-radius: 10px;
    font-size: 15px;
    box-sizing: border-box;
}

/* Button */
.login-container input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: #2f3f52;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.2s;
}
.login-container input[type="submit"]:hover {
    background: #1f2d3d;
}

/* Error */
.error {
    margin-top: 15px;
    color: #e74c3c;
    font-size: 14px;
    font-weight: 600;
}
</style>

</head>
<body>

<div class="login-container">
    <h2>EasyRentals Login</h2>

    <form method="POST" action="login.php">

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
    </form>

    <?php
    if (isset($_SESSION['error'])){
        echo "<div class='error'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
    }
    ?>
</div>

</body>
</html>
