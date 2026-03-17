<?php
include "../config/db.php";
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
}

if (isset($_POST['submit'])) {
    $subject = $_POST['subject'];

    $query = "INSERT INTO subjects (subject_name) VALUES ('$subject')";
    mysqli_query($conn, $query);

    echo "Subject Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Add Subject</h2>

        <form method="POST">
            <input type="text" name="subject" placeholder="Subject Name" required>
            <button type="submit" name="submit">Add Subject</button>
        </form>
    </div>
</div>

</body>
</html>