<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Check Your Result 🎓</h2>

        <form method="POST">
            <input type="text" name="roll" placeholder="Enter Roll Number" required>
            <button type="submit" name="check">View Result</button>
        </form>

        <br>

        <?php
        include "../config/db.php";

        if (isset($_POST['check'])) {
            $roll = $_POST['roll'];

            $student_query = mysqli_query($conn, "SELECT * FROM students WHERE roll_no='$roll'");
            
            if (mysqli_num_rows($student_query) == 1) {

                $student = mysqli_fetch_assoc($student_query);
                $student_id = $student['id'];

                echo "<h3>".$student['name']."</h3>";
                echo "<p>Class: ".$student['class']."</p><br>";

                $result_query = mysqli_query($conn, "
                    SELECT subjects.subject_name, results.marks
                    FROM results
                    JOIN subjects ON results.subject_id = subjects.id
                    WHERE results.student_id = '$student_id'
                ");

                $total = 0;
                $count = 0;

                echo "<table border='1' width='100%' style='text-align:center;'>";
                echo "<tr><th>Subject</th><th>Marks</th></tr>";

                while ($row = mysqli_fetch_assoc($result_query)) {
                    echo "<tr>";
                    echo "<td>".$row['subject_name']."</td>";
                    echo "<td>".$row['marks']."</td>";
                    echo "</tr>";

                    $total += $row['marks'];
                    $count++;
                }

                echo "</table><br>";

                if ($count > 0) {
                    $percentage = $total / $count;
                    echo "<h3>Total: $total</h3>";
                    echo "<h3>Percentage: ".round($percentage,2)."%</h3>";

                    if ($percentage >= 40) {
                        echo "<h3 style='color:lightgreen;'>Status: PASS</h3>";
                    } else {
                        echo "<h3 style='color:red;'>Status: FAIL</h3>";
                    }
                } else {
                    echo "No results found.";
                }

            } else {
                echo "Student not found!";
            }
        }
        ?>
    </div>
</div>

</body>
</html>