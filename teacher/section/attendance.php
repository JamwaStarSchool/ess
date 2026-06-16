<?php

session_start();

include('../../db_connect.php');

$students = null;

$class = '';
$date = '';

/*
|--------------------------------------------------------------------------
LOAD STUDENTS
|--------------------------------------------------------------------------
*/

if(isset($_GET['load'])){

    $class =
    $_GET['class'];

    $date =
    $_GET['date'];

    $students =
    mysqli_query($conn, "

    SELECT *

    FROM students

    WHERE class='$class'

    ORDER BY student_name ASC

    ");
}

/*
|--------------------------------------------------------------------------
SAVE ATTENDANCE
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_attendance'])){

    $class =
    $_POST['class'];

    $date =
    $_POST['date'];

    foreach($_POST['status'] as $student_id => $status){

        $check =
        mysqli_query($conn, "

        SELECT *

        FROM attendance

        WHERE student_id='$student_id'

        AND attendance_date='$date'

        ");

        if(mysqli_num_rows($check) > 0){

            mysqli_query($conn, "

            UPDATE attendance

            SET status='$status'

            WHERE student_id='$student_id'

            AND attendance_date='$date'

            ");

        } else {

            mysqli_query($conn, "

            INSERT INTO attendance(

            student_id,
            class,
            attendance_date,
            status

            )

            VALUES(

            '$student_id',
            '$class',
            '$date',
            '$status'

            )

            ");
        }
    }

    $success =
    "Attendance Saved Successfully";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>

Teacher Attendance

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

select,
input{

    padding:10px;
}

button{

    background:#27ae60;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

.success{

    background:#27ae60;
    color:white;
    padding:12px;
    border-radius:5px;
    margin-bottom:20px;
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

📋 Attendance Register

</h2>

<br>

<?php if(isset($success)){ ?>

<div class="success">

<?= $success ?>

</div>

<?php } ?>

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
name="load">

Load Students

</button>

</form>

</div>

<?php if($students != null){ ?>

<div class="card">

<form method="POST">

<input
type="hidden"
name="class"
value="<?= $class ?>">

<input
type="hidden"
name="date"
value="<?= $date ?>">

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

while($student =
mysqli_fetch_assoc($students)){

?>

<tr>

<td>

<?= $count++ ?>

</td>

<td>

<?= $student['student_name'] ?>

</td>

<td>

<select
name="status[<?= $student['id'] ?>]">

<option value="Present" selected>

Present

</option>

<option value="Absent">

Absent

</option>

</select>

</td>

</tr>

<?php } ?>

</table>

<br>

<button
type="submit"
name="save_attendance">

Save Attendance

</button>

</form>

</div>

<?php } ?>

</body>
</html>