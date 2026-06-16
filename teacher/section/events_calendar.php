<?php
session_start();
include('../../db_connect.php');

// Fetch all upcoming events
$today = date('Y-m-d');
$events_query = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= '$today' ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Events Calendar | Jamwa Star School</title>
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
            max-width: 900px;
            margin: auto;
            margin-top: 60px;
        }
        h2 {
            text-align: center;
            color: #5a189a;
            margin-bottom: 20px;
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
        .no-events {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: green;
        }
    </style>
</head>
<body>

<!-- 🔵 Back Button -->
<a href="../dashboard.php" class="back-button">⬅️ Back</a>

<div class="container">
    <div class="card">
        <h2>📅 Upcoming Events Calendar</h2>

        <?php
        if (mysqli_num_rows($events_query) > 0) {
            echo "<table>";
            echo "<tr><th>Event Title</th><th>Date</th><th>Description</th></tr>";

            while ($event = mysqli_fetch_assoc($events_query)) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($event['event_title'])."</td>";
                echo "<td>".date('d M Y', strtotime($event['event_date']))."</td>";
                echo "<td>".htmlspecialchars($event['event_description'])."</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<div class='no-events'>✅ No upcoming events at the moment.</div>";
        }
        ?>

    </div>
</div>

</body>
</html>
