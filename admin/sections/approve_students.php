<?php
session_start();
include('../../db_connect.php');

// Fetch students pending approval
$pending_students = mysqli_query($conn, "SELECT * FROM students WHERE approval_status='Pending'");

// Handle Approve Student
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE students SET approval_status='Approved' WHERE id='$id'");
    header("Location: approve_students.php");
    exit();
}

// Handle Reject Student
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
    header("Location: approve_students.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Students - Jamwa Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f8;
        }
        .container {
            padding: 40px;
            max-width: 1000px;
            margin: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #800000;
            color: white;
        }
        a.button {
            padding: 8px 15px;
            background: #3498db;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        a.button:hover {
            background: #2980b9;
        }
        .back-button {
            margin-bottom: 20px;
        }
        .back-button a {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .back-button a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="back-button">
        <a href="../dashboard.php">⬅️ Back to Dashboard</a>
    </div>

    <h2 style="text-align:center;color:#5a189a;">🧑‍🎓 Approve Students</h2>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Gender</th>
            <th>Class</th>
            <th>Parent Phone</th>
            <th>Actions</th>
        </tr>
        <?php
        if (mysqli_num_rows($pending_students) > 0) {
            while ($student = mysqli_fetch_assoc($pending_students)) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($student['student_name'])."</td>";
                echo "<td>".$student['gender']."</td>";
                echo "<td>".$student['class']."</td>";
                echo "<td>".$student['parent_phone']."</td>";
                echo "<td>
                        <a class='button' href='approve_students.php?approve=".$student['id']."'>Approve</a>
                        <a class='button' style='background:#e74c3c;' href='approve_students.php?reject=".$student['id']."'>Reject</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>✅ No pending students found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
