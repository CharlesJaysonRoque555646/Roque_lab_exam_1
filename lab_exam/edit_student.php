<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
    $row = mysqli_fetch_assoc($result);

    if(!$row){
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students SET 
        full_name='$name',
        email='$email',
        course='$course'
        WHERE student_id='$id'");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <form method="POST">
        <label>Student ID</label>
        <input type="number" value="<?php echo $row['student_id']; ?>" disabled>

        <label>Full Name</label>
        <input type="text" name="name" 
               value="<?php echo $row['full_name']; ?>" required>

        <label>Email</label>
        <input type="text" name="email" 
               value="<?php echo $row['email']; ?>" required>

        <label>Course</label>
        <input type="text" name="course" 
               value="<?php echo $row['course']; ?>" required>

        <button type="submit" name="update">Update Student</button>
        <a href="index.php">
            <button type="button">Back</button>
        </a>
    </form>
</div>

</body>
</html>