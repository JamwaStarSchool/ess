<?php
session_start();
include('../../db_connect.php');

// Secure Admin Check
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Unauthorized Access! Please Login as Admin.'); window.location.href='../login.php';</script>";
    exit();
}

// Auto Delete Old Events
$today = date('Y-m-d');
mysqli_query($conn, "DELETE FROM admin_diary WHERE event_date < '$today'");

// Handle Add New Event/Booking
if (isset($_POST['add_event'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $event_date = $_POST['event_date'];

    mysqli_query($conn, "INSERT INTO admin_diary (title, content, event_date) 
    VALUES ('$title', '$content', '$event_date')");
}

// Fetch all Diary Entries
$diary_entries = mysqli_query($conn, "SELECT * FROM admin_diary ORDER BY event_date ASC");

// Check for Upcoming Events (1 day before)
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$upcoming_events = mysqli_query($conn, "SELECT * FROM admin_diary WHERE event_date = '$tomorrow'");
$has_upcoming = mysqli_num_rows($upcoming_events) > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Diary - Jamwa Star School</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1100px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 6px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #800000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #5a189a; color: white; }
        form { margin-bottom: 20px; }
        label { font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; }
        input[type="submit"], .btn { background: #800000; color: white; font-weight: bold; border: none; cursor: pointer; padding: 10px 20px; }
        input[type="submit"]:hover, .btn:hover { background: #a83232; }
        .reminder { background: red; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; }
        .back-btn { margin-bottom: 20px; }
        .back-btn a { background: #3498db; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .back-btn a:hover { background: #2980b9; }
    </style>
</head>
<body>

<div class="container">

    <div class="back-btn">
        <a href="../dashboard.php">⬅️ Back to Dashboard</a>
    </div>

    <h2>📔 Admin Diary</h2>

    <!-- Add Event Form -->
    <form method="POST">
        <h3>➕ Add New Booking / Event</h3>

        <label>Event Title:</label>
        <input type="text" name="title" required>

        <label>Event Date:</label>
        <input type="date" name="event_date" required>

        <label>Content/Details:</label>
        <textarea name="content" rows="4" required></textarea>

        <input type="submit" name="add_event" value="Add Event">
    </form>

    <!-- Diary Table -->
    <h3>📅 Diary Entries</h3>
    <table>
        <tr>
            <th>Event Title</th>
            <th>Content</th>
            <th>Event Date</th>
            <th>Reminder</th>
        </tr>

        <?php
        if (mysqli_num_rows($diary_entries) > 0) {
            while ($row = mysqli_fetch_assoc($diary_entries)) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($row['title'])."</td>";
                echo "<td>".htmlspecialchars($row['content'])."</td>";
                echo "<td>".$row['event_date']."</td>";

                if ($row['event_date'] == $tomorrow) {
                    echo "<td><span class='reminder'>Upcoming Tomorrow!</span></td>";
                } else {
                    echo "<td>---</td>";
                }

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Diary Entries Found</td></tr>";
        }
        ?>
    </table>

</div>

<?php if($has_upcoming): ?>
<script>
Swal.fire({
    title: '⏰ Reminder!',
    text: 'You have event(s) scheduled for tomorrow!',
    icon: 'warning',
    confirmButtonText: 'Okay'
});
</script>
<?php endif; ?>

</body>
</html>
