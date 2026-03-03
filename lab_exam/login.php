<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin"){
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Wrong username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/login_style.css">
</head>
<body>

<div class="container1" id="outer">
    <h2>Welcome to Student Management System</h2>
    <h3>Enter Your Credentials To Login</h3>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <div class="container2">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="container2">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
