<?php
session_start();
include('../../db_connect.php');

// Handle Add Event
if (isset($_POST['add_event'])) {
    $title = $_POST['event_title'];
    $date = $_POST['event_date'];
    $description = $_POST['event_description'];

    mysqli_query($conn, "INSERT INTO events (event_title, event_date, event_description) 
                         VALUES ('$title', '$date', '$description')");
    $success = "✅ Event added successfully!";
}

// Handle Delete Event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM events WHERE id='$id'");
    $success = "✅ Event deleted successfully!";
}

// Handle Edit Event
if (isset($_POST['edit_event'])) {
    $id = $_POST['event_id'];
    $title = $_POST['event_title'];
    $date = $_POST['event_date'];
    $description = $_POST['event_description'];

    mysqli_query($conn, "UPDATE events SET event_title='$title', event_date='$date', event_description='$description' WHERE id='$id'");
    $success = "✅ Event updated successfully!";
}

// Fetch all events
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");

// If editing
$edit_mode = false;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    $edit_event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$edit_id'"));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events - Jamwa Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7f8;
            margin: 0;
            padding: 0;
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
            margin-top: 40px;
        }
        h2 {
            text-align: center;
            color: #5a189a;
            margin-bottom: 20px;
        }
        form input[type="text"], form input[type="date"], form textarea, form input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #fafafa;
            font-size: 16px;
        }
        textarea {
            height: 100px;
            resize: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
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
        a.button {
            padding: 6px 12px;
            background: #5a189a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        a.button:hover {
            background: #7209b7;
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

<body>

<!-- Styled Back Button -->
<div style="margin: 20px;">
    <a href="../dashboard.php" style="
        display: inline-block;
        background-color: #3498db;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        transition: background-color 0.3s;
    ">
        ⬅️ Back to Dashboard
    </a>
</div>

<!-- Now your normal page content (Manage Events title and forms) -->
<h2>🛠️ Manage School Events</h2>

<div class="container">
    <div class="card">
        <h2>🛠️ Manage School Events</h2>

        <?php 
        if (isset($success)) echo "<div class='message'>$success</div>";
        ?>

        <!-- Add or Edit Event Form -->
        <form action="" method="POST">
            <?php if ($edit_mode) { ?>
                <input type="hidden" name="event_id" value="<?php echo $edit_event['id']; ?>">
                <input type="text" name="event_title" value="<?php echo htmlspecialchars($edit_event['event_title']); ?>" required placeholder="Event Title">
                <input type="date" name="event_date" value="<?php echo $edit_event['event_date']; ?>" required>
                <textarea name="event_description" required placeholder="Event Description"><?php echo htmlspecialchars($edit_event['event_description']); ?></textarea>
                <input type="submit" name="edit_event" value="Update Event">
            <?php } else { ?>
                <input type="text" name="event_title" required placeholder="Event Title">
                <input type="date" name="event_date" required>
                <textarea name="event_description" required placeholder="Event Description"></textarea>
                <input type="submit" name="add_event" value="Add Event">
            <?php } ?>
        </form>

        <!-- Events Table -->
        <table>
            <tr>
                <th>Event Title</th>
                <th>Event Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            <?php
            if (mysqli_num_rows($events) > 0) {
                while ($row = mysqli_fetch_assoc($events)) {
                    echo "<tr>";
                    echo "<td>".htmlspecialchars($row['event_title'])."</td>";
                    echo "<td>".date('d M Y', strtotime($row['event_date']))."</td>";
                    echo "<td>".htmlspecialchars($row['event_description'])."</td>";
                    echo "<td>
                        <a href='manage_events.php?edit=".$row['id']."' class='button'>Edit</a> 
                        <a href='manage_events.php?delete=".$row['id']."' class='button' style='background:#d00000;'>Delete</a>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No events found.</td></tr>";
            }
            ?>
        </table>

    </div>
</div>

</body>
</html>
