<?php
include "../config/db.php";
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
}

if (isset($_POST['submit'])) {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $email = $_POST['email'];

    $query = "INSERT INTO students (roll_no, name, class, email) 
              VALUES ('$roll','$name','$class','$email')";
    mysqli_query($conn, $query);

    echo "Student Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Add Student</h2>

        <form method="POST">
            <input type="text" name="roll" placeholder="Roll Number" required>
            <input type="text" name="name" placeholder="Student Name" required>
            <input type="text" name="class" placeholder="Class" required>
            <input type="email" name="email" placeholder="Email" required>

            <button type="submit" name="submit">Add Student</button>
        </form>
    </div>
</div>

</body>
</html>