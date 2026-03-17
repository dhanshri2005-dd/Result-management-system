<?php
include "../config/db.php";
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
}

$students = mysqli_query($conn, "SELECT * FROM students");
$subjects = mysqli_query($conn, "SELECT * FROM subjects");

if (isset($_POST['submit'])) {
    $student_id = $_POST['student'];
    $subject_id = $_POST['subject'];
    $marks = $_POST['marks'];

    $query = "INSERT INTO results (student_id, subject_id, marks) 
              VALUES ('$student_id','$subject_id','$marks')";
    mysqli_query($conn, $query);

    echo "Result Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Result</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Add Result</h2>

        <form method="POST">

            <select name="student" required>
                <option value="">Select Student</option>
                <?php while($row = mysqli_fetch_assoc($students)) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <br><br>

            <select name="subject" required>
                <option value="">Select Subject</option>
                <?php while($row = mysqli_fetch_assoc($subjects)) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['subject_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <br><br>

            <input type="number" name="marks" placeholder="Marks" required>

            <button type="submit" name="submit">Add Result</button>
        </form>
    </div>
</div>

</body>
</html>