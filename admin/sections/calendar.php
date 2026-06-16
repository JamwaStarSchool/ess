<?php

session_start();

include('../../db_connect.php');

/*
|--------------------------------------------------------------------------
ADD EVENT
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(isset($_POST['add_event'])){

        $event_name =
        mysqli_real_escape_string(
        $conn,
        $_POST['event_name']
        );

        $event_date =
        $_POST['event_date'];

        $event_type =
        mysqli_real_escape_string(
        $conn,
        $_POST['event_type']
        );

        mysqli_query($conn, "

        INSERT INTO calendar(

        event_name,
        event_date,
        event_type

        )

        VALUES(

        '$event_name',
        '$event_date',
        '$event_type'

        )

        ");
    }
}

/*
|--------------------------------------------------------------------------
GET ONLY UPCOMING EVENTS
|--------------------------------------------------------------------------
*/

$today = date('Y-m-d');

$events =
mysqli_query($conn, "

SELECT *

FROM calendar

WHERE event_date >= '$today'

ORDER BY event_date ASC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

School Calendar

</title>

<style>

body{

    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:0;
}

header{

    background:#800000;
    color:white;
    text-align:center;
    padding:20px;
}

.container{

    width:95%;
    margin:auto;
    margin-top:20px;
}

.back-btn{

    margin-bottom:20px;
}

.back-btn a{

    background:#3498db;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:8px;
    display:inline-block;
}

.card{

    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

table{

    width:100%;
    border-collapse:collapse;
}

table th{

    background:#800000;
    color:white;
    padding:12px;
}

table td{

    border:1px solid #ddd;
    padding:10px;
}

input{

    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{

    background:#27ae60;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{

    background:#219150;
}

@media(max-width:768px){

    table{

        font-size:12px;
    }

    .container{

        width:98%;
    }
}

</style>

</head>

<body>

<header>

<h2>

📅 School Calendar

</h2>

</header>

<div class="container">

<div class="back-btn">

<a href="../dashboard.php">

⬅ Back to Dashboard

</a>

</div>

<!-- UPCOMING EVENTS -->

<div class="card">

<h3>

Upcoming Events

</h3>

<br>

<table>

<tr>

<th>#</th>
<th>Event Name</th>
<th>Event Date</th>
<th>Event Type</th>

</tr>

<?php

$count = 1;

while($event =
mysqli_fetch_assoc($events)){

?>

<tr>

<td>

<?= $count++ ?>

</td>

<td>

<?= $event['event_name'] ?>

</td>

<td>

<?= $event['event_date'] ?>

</td>

<td>

<?= $event['event_type'] ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<!-- ADD EVENT -->

<div class="card">

<h3>

➕ Add New Event

</h3>

<br>

<form method="POST">

<label>

Event Name

</label>

<br><br>

<input
type="text"
name="event_name"
required>

<br><br>

<label>

Event Date

</label>

<br><br>

<input
type="date"
name="event_date"
required>

<br><br>

<label>

Event Type

</label>

<br><br>

<input
type="text"
name="event_type"
required>

<br><br>

<button
type="submit"
name="add_event">

Add Event

</button>

</form>

</div>

</div>

</body>
</html>