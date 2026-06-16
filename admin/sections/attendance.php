<?php

session_start();

include('../../db_connect.php');

$attendance = null;

$class = '';
$date = '';

$total_present = 0;
$total_absent = 0;

if(isset($_GET['view'])){

    $class =
    $_GET['class'];

    $date =
    $_GET['date'];

    $attendance =
    mysqli_query($conn, "

    SELECT

    attendance.*,

    students.student_name

    FROM attendance

    LEFT JOIN students

    ON attendance.student_id = students.id

    WHERE attendance.class='$class'

    AND attendance.attendance_date='$date'

    ORDER BY students.student_name ASC

    ");

    $present =
    mysqli_query($conn, "

    SELECT COUNT(*) as total

    FROM attendance

    WHERE class='$class'

    AND attendance_date='$date'

    AND status='Present'

    ");

    $total_present =
    mysqli_fetch_assoc(
    $present
    )['total'];

    $absent =
    mysqli_query($conn, "

    SELECT COUNT(*) as total

    FROM attendance

    WHERE class='$class'

    AND attendance_date='$date'

    AND status='Absent'

    ");

    $total_absent =
    mysqli_fetch_assoc(
    $absent
    )['total'];
}

?>

<!DOCTYPE html>
<html>

<head>

<title>

Admin Attendance

</title>

<style>

body{

    font-family:'Segoe UI';
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.card{

    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

.stats{

    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(200px,1fr));

    gap:20px;
}

.stat{

    padding:25px;
    color:white;
    border-radius:10px;
    text-align:center;
    text-decoration:none;
    font-size:20px;
    font-weight:bold;
}

.green{

    background:#27ae60;
}

.red{

    background:#e74c3c;
}

table{

    width:100%;
    border-collapse:collapse;
}

th{

    background:#800000;
    color:white;
    padding:12px;
}

td{

    border:1px solid #ddd;
    padding:10px;
}

button{

    background:#27ae60;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
}

select,
input{

    padding:10px;
}

</style>

</head>

<body>
<div style="margin-bottom:20px;">

<a href="../dashboard.php"

style="

background:#3498db;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
display:inline-block;

">

⬅ Back to Dashboard

</a>

</div>

<div class="card">

<h2>

📋 View Attendance

</h2>

<br>

<form method="GET">

<select
name="class"
required>

<option value="">
Select Class
</option>

<option>Play Group</option>
<option>PP1</option>
<option>PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option>Grade $i</option>";

}

?>

</select>

<input
type="date"
name="date"
required>

<button
type="submit"
name="view">

View Attendance

</button>

</form>

</div>

<?php if($attendance != null){ ?>

<div class="stats">

<a href="?view=1&class=<?= $class ?>&date=<?= $date ?>&filter=Present"
class="stat green">

Present Students

<br><br>

<?= $total_present ?>

</a>

<a href="?view=1&class=<?= $class ?>&date=<?= $date ?>&filter=Absent"
class="stat red">

Absent Students

<br><br>

<?= $total_absent ?>

</a>

</div>

<br>

<div class="card">

<h3>

<?= $class ?>

-

<?= $date ?>

</h3>

<br>

<table>

<tr>

<th>#</th>
<th>Student Name</th>
<th>Status</th>

</tr>

<?php

$count = 1;

$filter =
$_GET['filter'] ?? '';

mysqli_data_seek($attendance,0);

while($row =
mysqli_fetch_assoc($attendance)){

    if(

    $filter != ''

    &&

    $row['status'] != $filter

    ){

        continue;
    }

?>

<tr>

<td>

<?= $count++ ?>

</td>

<td>

<?= $row['student_name'] ?>

</td>

<td>

<?= $row['status'] ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

</body>
</html>