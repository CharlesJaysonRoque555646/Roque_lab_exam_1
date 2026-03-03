<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "INSERT INTO students 
        (student_id, full_name, email, course)
        VALUES('$id','$name','$email','$course')");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Add Student</h2>

    <form method="POST">
        <label>Student ID</label>
        <input type="number" name="id" required>

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="text" name="email" required>

        <label>Course</label>
        <input type="text" name="course" required>

        <button type="submit" name="add">Add Student</button>
        <a href="index.php">
            <button type="button">Back</button>
        </a>
    </form>
</div>

</body>
</html>