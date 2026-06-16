<?php
session_start();
include('../../db_connect.php');

// Save Health Check
if (isset($_POST['save_health'])) {
    $class = $_POST['class'];
    $date = $_POST['health_date'];

    foreach ($_POST['health_status'] as $student_id => $status) {
        if (!empty($status)) {
            // Only save if there is a sickness note
            mysqli_query($conn, "INSERT INTO health_check (student_id, class, health_date, health_status) 
                                 VALUES ('$student_id', '$class', '$date', '$status')");
        }
    }
    $success = "✅ Health Check uploaded successfully!";
}

// Select Class and Date
$class = $_POST['class'] ?? null;
$date = $_POST['health_date'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Health Check | Jamwa Star School (Teachers)</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7f8;
            margin: 0;
            padding: 0;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: none;
            padding: 8px 15px;
            background: #5a189a;
            color: #fff;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
        }
        .back-button:hover {
            background: #7209b7;
        }
        .container {
            padding: 40px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            max-width: 1000px;
            margin: auto;
            margin-top: 60px;
        }
        h2 {
            text-align: center;
            color: #5a189a;
            margin-bottom: 20px;
        }
        select, input[type="date"], input[type="submit"], input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #fafafa;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 16px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #5a189a;
            color: white;
        }
        .message {
            background: #d3f9d8;
            padding: 10px;
            margin-bottom: 15px;
            border-left: 6px solid #38b000;
            color: #155724;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<!-- 🔵 Back Button to Teacher Dashboard -->
<a href="../dashboard.php" class="back-button">⬅️ Back</a>

<div class="container">
    <div class="card">
        <h2>🩺 Upload Health Check (Class Teacher)</h2>

        <?php 
        if (isset($success)) echo "<div class='message'>$success</div>";
        ?>

        <?php if (!isset($class)) { ?>

        <!-- Select Class and Date Form -->
        <form action="" method="POST">
            <label for="class">Select Class:</label>
            <select name="class" required>
                <option value="">-- Select Class --</option>
                <?php
                for ($i = 1; $i <= 9; $i++) {
                    echo "<option value='Grade $i'>Grade $i</option>";
                }
                ?>
            </select>

            <label for="health_date">Select Date:</label>
            <input type="date" name="health_date" required>

            <input type="submit" value="Load Students">
        </form>

        <?php } else { ?>

        <!-- Health Check Entry Table -->
        <form action="" method="POST">
            <input type="hidden" name="class" value="<?php echo $class; ?>">
            <input type="hidden" name="health_date" value="<?php echo $date; ?>">

            <table>
                <tr>
                    <th>Student Name</th>
                    <th>Health Status (Leave blank if Healthy)</th>
                </tr>
                <?php
                $students = mysqli_query($conn, "SELECT * FROM students WHERE class='$class'");
                if (mysqli_num_rows($students) > 0) {
                    while ($row = mysqli_fetch_assoc($students)) {
                        echo "<tr>";
                        echo "<td>".$row['student_name']."</td>";
                        echo "<td><input type='text' name='health_status[".$row['id']."]' placeholder='e.g., Fever, Headache'></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No students found for this class.</td></tr>";
                }
                ?>
            </table>

            <input type="submit" name="save_health" value="Save Health Check">
        </form>

        <?php } ?>

    </div>
</div>

</body>
</html>
