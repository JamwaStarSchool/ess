<?php
session_start();
include('../../db_connect.php');

// Admin Secure Login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Handle Upload New Student
if (isset($_POST['upload_student'])) {
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $parent_phone = mysqli_real_escape_string($conn, $_POST['parent_phone']);

    $insert = mysqli_query($conn, "INSERT INTO students (student_name, class, parent_phone) VALUES ('$student_name', '$class', '$parent_phone')");
    $message = $insert ? "✅ Student added successfully!" : "❌ Error: " . mysqli_error($conn);
}

// Handle Save Records
if (isset($_POST['save_records'])) {
    $class = $_POST['class'];
    $term = $_POST['term'];
    $record_type = $_POST['record_type'];
    $year = date('Y');

    foreach ($_POST['student_ids'] as $student_id) {
        if ($record_type == "results") {
            $math = $_POST['math_' . $student_id];
            $english = $_POST['english_' . $student_id];
            $science = $_POST['science_' . $student_id];
            $sst = $_POST['sst_' . $student_id];
            $cre = $_POST['cre_' . $student_id];

            $total = $math + $english + $science + $sst + $cre;
            $average = $total / 5;
            $feedback = ($average >= 80) ? "Excellent" : (($average >= 60) ? "Good" : (($average >= 40) ? "Average" : "Needs Improvement"));

            mysqli_query($conn, "INSERT INTO results (student_id, class, term, math, english, science, sst, cre, total, average, feedback, year) 
            VALUES ('$student_id', '$class', '$term', '$math', '$english', '$science', '$sst', '$cre', '$total', '$average', '$feedback', '$year')");
        }
        elseif ($record_type == "attendance") {
            $status = $_POST['attendance_' . $student_id];
            mysqli_query($conn, "INSERT INTO attendance_records (student_id, class, term, year, status) 
            VALUES ('$student_id', '$class', '$term', '$year', '$status')");
        }
        elseif ($record_type == "health") {
            $health = $_POST['health_' . $student_id];
            mysqli_query($conn, "INSERT INTO health_records (student_id, class, term, year, health_status) 
            VALUES ('$student_id', '$class', '$term', '$year', '$health')");
        }
    }

    $save_message = "✅ Records saved successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students & Records - Admin Portal</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 6px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #800000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #5a189a; color: white; }
        input, select { width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 6px; border: 1px solid #ccc; }
        input[type="submit"] { background: #800000; color: white; font-weight: bold; }
        input[type="submit"]:hover { background: #a83232; }
        .message { padding: 10px; background: #d4edda; color: green; margin-bottom: 20px; border-radius: 5px; }
        .back-btn a { background: #3498db; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .back-btn a:hover { background: #2980b9; }
    </style>
</head>
<body>

<div class="back-btn">
    <a href="../dashboard.php">⬅️ Back to Dashboard</a>
</div>

<div class="container">
    <h2>➕ Upload New Student</h2>

    <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <label>Student Name:</label>
        <input type="text" name="student_name" required>

        <label>Class:</label>
        <select name="class" required>
            <option value="">--Select Class--</option>
            <option value="Playgroup">Playgroup</option>
            <option value="PP1">PP1</option>
            <option value="PP2">PP2</option>
            <?php for ($i=1; $i<=9; $i++) { echo "<option value='Grade $i'>Grade $i</option>"; } ?>
        </select>

        <label>Parent's Phone Number:</label>
        <input type="text" name="parent_phone" required>

        <input type="submit" name="upload_student" value="Upload Student">
    </form>

    <h2>📋 Parent Contacts List</h2>
    <table>
        <tr><th>Student Name</th><th>Class</th><th>Parent Phone</th></tr>
        <?php
        $parents = mysqli_query($conn, "SELECT * FROM students ORDER BY class, student_name");
        while ($row = mysqli_fetch_assoc($parents)) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($row['student_name'])."</td>";
            echo "<td>".$row['class']."</td>";
            echo "<td>".$row['parent_phone']."</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <hr>

    <h2>🧪 Upload Results / Attendance / Health</h2>

    <form method="POST">
        <label>Select Class:</label>
        <select name="class" required>
            <option value="">--Select Class--</option>
            <?php for ($i=1; $i<=9; $i++) { echo "<option value='Grade $i'>Grade $i</option>"; } ?>
        </select>

        <label>Select Term:</label>
        <select name="term" required>
            <option value="">--Select Term--</option>
            <option value="Term 1">Term 1</option>
            <option value="Term 2">Term 2</option>
            <option value="Term 3">Term 3</option>
        </select>

        <label>Record Type:</label>
        <select name="record_type" required>
            <option value="">--Select Type--</option>
            <option value="results">Results</option>
            <option value="attendance">Attendance</option>
            <option value="health">Health Check</option>
        </select>

        <input type="submit" name="load_students" value="Load Students">
    </form>

<?php
if (isset($_POST['load_students']) && !empty($_POST['class']) && !empty($_POST['record_type'])) {
    $class = $_POST['class'];
    $record_type = $_POST['record_type'];

    $students = mysqli_query($conn, "SELECT * FROM students WHERE class='$class' ORDER BY student_name");

    if (mysqli_num_rows($students) > 0) {
        echo "<form method='POST'>";
        echo "<input type='hidden' name='class' value='$class'>";
        echo "<input type='hidden' name='term' value='".$_POST['term']."'>";
        echo "<input type='hidden' name='record_type' value='$record_type'>";
        echo "<table>";
        echo "<tr><th>Student Name</th>";

        if ($record_type == 'results') {
            echo "<th>Math</th><th>English</th><th>Science</th><th>SST</th><th>CRE</th>";
        } elseif ($record_type == 'attendance') {
            echo "<th>Status (Present/Absent)</th>";
        } elseif ($record_type == 'health') {
            echo "<th>Health Status</th>";
        }

        echo "</tr>";

        while ($row = mysqli_fetch_assoc($students)) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($row['student_name'])."<input type='hidden' name='student_ids[]' value='".$row['id']."'></td>";

            if ($record_type == 'results') {
                echo "<td><input type='number' name='math_".$row['id']."' required></td>";
                echo "<td><input type='number' name='english_".$row['id']."' required></td>";
                echo "<td><input type='number' name='science_".$row['id']."' required></td>";
                echo "<td><input type='number' name='sst_".$row['id']."' required></td>";
                echo "<td><input type='number' name='cre_".$row['id']."' required></td>";
            } elseif ($record_type == 'attendance') {
                echo "<td>
                        <select name='attendance_".$row['id']."' required>
                            <option value='Present'>Present</option>
                            <option value='Absent'>Absent</option>
                        </select>
                      </td>";
            } elseif ($record_type == 'health') {
                echo "<td>
                        <select name='health_".$row['id']."' required>
                            <option value='Good'>Good</option>
                            <option value='Sick'>Sick</option>
                            <option value='Other'>Other</option>
                        </select>
                      </td>";
            }

            echo "</tr>";
        }

        echo "</table><br>";
        echo "<input type='submit' name='save_records' value='Save Records'>";
        echo "</form>";
    } else {
        echo "<p style='text-align:center;color:red;'>⚠️ No students found for selected class.</p>";
    }
}
?>

</div>

</body>
</html>
