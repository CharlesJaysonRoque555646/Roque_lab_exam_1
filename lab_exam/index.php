<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/index_styles.css">
    <title>Document</title>
</head>
<body>
    <div class="container" id="outer">
            <h2>Welcome to Student Management System</h2>
            <h3>Enter Your Credentials To Login</h3>
        <div class="container">
            <label for="username">Username</label>
            <input type="text" id="username" required>
        </div>
        <div class="container">
            <label for="password">Password</label>
            <input type="password" id="password" required>
        </div>
        <button type="submit">Login</button>
    </div>
</body>
</html>