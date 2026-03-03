<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/index_style.css">
</head>
<body>

<div class="container">

    <h2>Student List</h2>

    <div style="text-align:center; margin-bottom:15px;">
        <a class="action-btn" href="add_student.php">
            Add Student
        </a>
    </div>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td>
                <a class="action-btn"
                   href="edit_student.php?id=<?php echo $row['student_id']; ?>">
                   Edit
                </a>

                <a class="action-btn delete"
                   onclick="return confirm('Delete this student?')"
                   href="delete_student.php?id=<?php echo $row['student_id']; ?>">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

<div class="logout-btn">
    <a class="action-btn logout_button" href="logout.php">
        Logout
    </a>
</div>

</body>
</html>