<?php
session_start();

include('../../db_connect.php');

/*
|--------------------------------------------------------------------------
APPROVE TEACHER
|--------------------------------------------------------------------------
*/

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query($conn,

    "UPDATE teachers
    SET status='approved'
    WHERE id='$id'");

    header("Location: approve_teachers.php");
    exit();
}

/*
|--------------------------------------------------------------------------
DEACTIVATE TEACHER
|--------------------------------------------------------------------------
*/

if(isset($_GET['deactivate'])){

    $id = $_GET['deactivate'];

    mysqli_query($conn,

    "UPDATE teachers
    SET status='deactivated'
    WHERE id='$id'");

    header("Location: approve_teachers.php");
    exit();
}

/*
|--------------------------------------------------------------------------
ACTIVATE TEACHER
|--------------------------------------------------------------------------
*/

if(isset($_GET['activate'])){

    $id = $_GET['activate'];

    mysqli_query($conn,

    "UPDATE teachers
    SET status='approved'
    WHERE id='$id'");

    header("Location: approve_teachers.php");
    exit();
}

/*
|--------------------------------------------------------------------------
DELETE TEACHER
|--------------------------------------------------------------------------
*/

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,

    "DELETE FROM teachers
    WHERE id='$id'");

    header("Location: approve_teachers.php");
    exit();
}

/*
|--------------------------------------------------------------------------
FETCH ALL TEACHERS
|--------------------------------------------------------------------------
*/

$teachers = mysqli_query($conn,

"SELECT * FROM teachers
ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

ESS Teacher Management

</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Segoe UI',sans-serif;

    background:#f4f7fb;

    padding:30px;
}

.container{

    max-width:1200px;

    margin:auto;
}

.top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;
}

.top h2{

    color:#800000;

    font-size:30px;
}

.back-btn{

    background:#3498db;

    color:white;

    text-decoration:none;

    padding:12px 18px;

    border-radius:10px;

    font-weight:bold;
}

table{

    width:100%;

    border-collapse:collapse;

    background:white;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

th{

    background:#800000;

    color:white;

    padding:15px;

    font-size:15px;
}

td{

    padding:14px;

    border-bottom:1px solid #eee;

    text-align:center;
}

.status{

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:bold;

    color:white;
}

.pending{

    background:#f39c12;
}

.approved{

    background:#27ae60;
}

.deactivated{

    background:#7f8c8d;
}

.action-btn{

    text-decoration:none;

    color:white;

    padding:8px 12px;

    border-radius:8px;

    font-size:13px;

    font-weight:bold;

    margin:2px;

    display:inline-block;
}

.approve{

    background:#27ae60;
}

.deactivate{

    background:#e67e22;
}

.activate{

    background:#2980b9;
}

.delete{

    background:#e74c3c;
}

.no-data{

    padding:25px;

    text-align:center;

    color:#666;
}

</style>

</head>

<body>

<div class="container">

<div class="top">

<h2>

👨‍🏫 ESS Teacher Management

</h2>

<a href="../dashboard.php"
class="back-btn">

⬅ Back Dashboard

</a>

</div>

<table>

<tr>

<th>ID</th>

<th>Teacher Name</th>

<th>Username</th>

<th>Status</th>

<th>Actions</th>

</tr>

<?php

if(mysqli_num_rows($teachers)>0){

    while($teacher=mysqli_fetch_assoc($teachers)){

        $statusClass = $teacher['status'];

        echo "<tr>";

        echo "<td>".$teacher['id']."</td>";

        echo "<td>".$teacher['name']."</td>";

        echo "<td>".$teacher['username']."</td>";

        echo "

        <td>

        <span class='status $statusClass'>

        ".$teacher['status']."

        </span>

        </td>";

        echo "<td>";

        /*
        |--------------------------------------------------------------------------
        PENDING
        |--------------------------------------------------------------------------
        */

        if($teacher['status']=='pending'){

            echo "

            <a class='action-btn approve'
            href='approve_teachers.php?approve=".$teacher['id']."'>
            Approve
            </a>
            ";
        }

        /*
        |--------------------------------------------------------------------------
        APPROVED
        |--------------------------------------------------------------------------
        */

        if($teacher['status']=='approved'){

            echo "

            <a class='action-btn deactivate'
            href='approve_teachers.php?deactivate=".$teacher['id']."'>
            Deactivate
            </a>
            ";
        }

        /*
        |--------------------------------------------------------------------------
        DEACTIVATED
        |--------------------------------------------------------------------------
        */

        if($teacher['status']=='deactivated'){

            echo "

            <a class='action-btn activate'
            href='approve_teachers.php?activate=".$teacher['id']."'>
            Activate
            </a>
            ";
        }

        /*
        |--------------------------------------------------------------------------
        DELETE
        |--------------------------------------------------------------------------
        */

        echo "

        <a class='action-btn delete'
        onclick='return confirm(\"Delete this teacher?\")'
        href='approve_teachers.php?delete=".$teacher['id']."'>
        Delete
        </a>

        ";

        echo "</td>";

        echo "</tr>";
    }

}else{

    echo "

    <tr>

    <td colspan='5'
    class='no-data'>

    No teachers found.

    </td>

    </tr>
    ";
}

?>

</table>

</div>

</body>
</html>
```
