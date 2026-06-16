<?php
session_start();
include('../../db_connect.php');

// Secure Admin Check
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Unauthorized Access! Please Login as Admin.'); window.location.href='../login.php';</script>";
    exit();
}

// Handle Approve, Reject, Respond
if (isset($_POST['update_application'])) {
    $app_id = $_POST['app_id'];
    $application_status = $_POST['application_status'];
    $school_response = mysqli_real_escape_string($conn, $_POST['school_response']);

    $update = mysqli_query($conn, "UPDATE applications SET application_status='$application_status', school_response='$school_response' WHERE id='$app_id'");

    if ($update) {
        $success = "✅ Application updated successfully!";
    } else {
        $error = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch Applications
$apps = mysqli_query($conn, "SELECT * FROM applications ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Applications - Jamwa Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #5a189a; color: white; }
        form { margin: 0; }
        textarea, select { width: 100%; }
        input[type="submit"] { background-color: #800000; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 5px; }
        .success, .error { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .back-btn { margin-bottom: 20px; }
        .back-btn a {
            display: inline-block; background: #3498db; color: white;
            padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;
        }
        .back-btn a:hover { background: #2980b9; }
    </style>
</head>
<body>

<div class="container">

    <div class="back-btn">
        <a href="../dashboard.php">⬅️ Back to Admin Dashboard</a>
    </div>

    <h2>📄 Manage Applications</h2>

    <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Class to Join</th>
            <th>Gender</th>
            <th>Parent Phone</th>
            <th>Results File</th>
            <th>Photo</th>
            <th>About Student</th>
            <th>Status</th>
            <th>Response</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($apps) > 0) {
            while ($row = mysqli_fetch_assoc($apps)) {
                echo "<tr>";
                // Normal student info
                echo "<td>".htmlspecialchars($row['student_name'])."</td>";
                echo "<td>".htmlspecialchars($row['class_to_join'])."</td>";
                echo "<td>".htmlspecialchars($row['gender'])."</td>";
                echo "<td>".htmlspecialchars($row['parent_phone'])."</td>";
                echo "<td>".($row['results_file'] ? "<a href='../../{$row['results_file']}' target='_blank'>View</a>" : "No File")."</td>";
                echo "<td>".($row['photo_file'] ? "<a href='../../{$row['photo_file']}' target='_blank'>View</a>" : "No Photo")."</td>";
                echo "<td>".htmlspecialchars($row['about_student'])."</td>";

                // Now form only inside Status, Response, and Action
                echo "<td>";
                echo "<form method='POST'>";
                echo "<input type='hidden' name='app_id' value='".$row['id']."'>";
                echo "<select name='application_status' required>
                        <option value='Pending' ".($row['application_status']=='Pending'?'selected':'').">Pending</option>
                        <option value='Approved' ".($row['application_status']=='Approved'?'selected':'').">Approved</option>
                        <option value='Rejected' ".($row['application_status']=='Rejected'?'selected':'').">Rejected</option>
                      </select>";
                echo "</td>";

                echo "<td><textarea name='school_response' rows='2'>".htmlspecialchars($row['school_response'])."</textarea></td>";

                echo "<td><input type='submit' name='update_application' value='Update'></td>";
                echo "</form>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='10'>No Applications Found</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
