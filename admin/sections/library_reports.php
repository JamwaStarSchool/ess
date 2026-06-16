<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

function getSubjects($class){

    if (in_array($class,
    ['Play Group', 'PP1', 'PP2'])) {

        return [

            'Mathematics_Activities',
            'Language_Activity',
            'Environmental_Activities',
            'Creative_Activities',
            'Religious_Activities',
            'Other_Activities'
        ];
    }

    elseif (in_array($class,
    ['Grade 1', 'Grade 2', 'Grade 3'])) {

        return [

            'Mathematics',
            'English',
            'Reading',
            'Kiswahili',
            'CRE',
            'Kusoma',
            'Jumla'
        ];
    }

    elseif (in_array($class,
    ['Grade 4', 'Grade 5', 'Grade 6'])) {

        return [

            'Mathematics',
            'English',
            'Kiswahili',
            'Science_and_Technology',
            'Agriculture_and_Nutrition',
            'Social_Studies',
            'CRE',
            'Creative_Arts_and_Sports'
        ];
    }

    elseif (in_array($class,
    ['Grade 7', 'Grade 8', 'Grade 9'])) {

        return [

            'Mathematics',
            'English',
            'Kiswahili',
            'CRE',
            'Social_Studies',
            'Integrated_Science',
            'Agriculture',
            'Pretechnical_Studies',
            'Creative_Arts_and_Sports'
        ];
    }

    return [];
}

$page = $_GET['page'] ?? '';
$class = $_GET['class'] ?? '';
$term = $_GET['term'] ?? '';

/*
|--------------------------------------------------------------------------
SAVE INVENTORY
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_inventory'])){

    $class =
    $_POST['class'];

    $subject =
    $_POST['subject'];

    $book_type =
    $_POST['book_type'];

    $total_books =
    $_POST['total_books'];

    mysqli_query($conn, "

    INSERT INTO library_inventory(

    class,
    subject,
    book_type,
    total_books,
    available_books

    )

    VALUES(

    '$class',
    '$subject',
    '$book_type',
    '$total_books',
    '$total_books'

    )

    ");
}

/*
|--------------------------------------------------------------------------
SAVE TEACHER COLLECTION
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_teacher_books'])){

    $teacher_name =
    $_POST['teacher_name'];

    $class =
    $_POST['class'];

    $subject =
    $_POST['subject'];

    $book_type =
    $_POST['book_type'];

    $books_given =
    $_POST['books_given'];

    $date_given =
    $_POST['date_given'];

    mysqli_query($conn, "

    INSERT INTO teacher_book_collection(

    teacher_name,
    class,
    subject,
    book_type,
    books_given,
    date_given

    )

    VALUES(

    '$teacher_name',
    '$class',
    '$subject',
    '$book_type',
    '$books_given',
    '$date_given'

    )

    ");

    mysqli_query($conn, "

    UPDATE library_inventory

    SET available_books =
    available_books - '$books_given'

    WHERE

    class='$class'

    AND subject='$subject'

    AND book_type='$book_type'

    ");
}

/*
|--------------------------------------------------------------------------
COUNTS
|--------------------------------------------------------------------------
*/

$total_issued =
mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM textbooks_issued
")
)['total'];

$returned_books =
mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM textbooks_issued
WHERE return_status='Returned'
")
)['total'];

$not_returned =
mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM textbooks_issued
WHERE return_status='Not Returned'
")
)['total'];

$damaged_books =
mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM textbooks_issued
WHERE condition_status='Bad'
")
)['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Library Management</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Segoe UI;
    background:#f4f6f9;
}

header{
    background:#800000;
    color:white;
    padding:20px;
    text-align:center;
    font-size:30px;
    font-weight:bold;
}

.container{
    width:98%;
    margin:auto;
    margin-top:20px;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}

.card{
    width:240px;
    height:170px;
    background:#800000;
    color:white;
    text-decoration:none;
    border-radius:15px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    transition:0.3s;
}

.card:hover{
    background:#a52a2a;
    transform:scale(1.03);
}

.card h1{
    margin:0;
    font-size:45px;
}

.box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-top:20px;
}

.form-top{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

input,select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#800000;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#a52a2a;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#800000;
    color:white;
    padding:10px;
}

td{
    border:1px solid #ddd;
    padding:10px;
}

.back{
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

.back a{
    background:#3498db;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:5px;
}

.report-title{
    background:#800000;
    color:white;
    padding:15px;
    border-radius:10px;
    margin-top:20px;
    text-align:center;
}

.good{
    color:green;
    font-weight:bold;
}

.bad{
    color:red;
    font-weight:bold;
}

</style>

</head>

<body>

<header>

📚 Library Management System

</header>

<div class="container">

<?php if($page == ''){ ?>

<div class="cards">

<a href="?page=issued"
class="card">

<div>

Issued Books

<h1>

<?= $total_issued ?>

</h1>

</div>

</a>

<a href="?page=returned"
class="card">

<div>

Returned Books

<h1>

<?= $returned_books ?>

</h1>

</div>

</a>

<a href="?page=notreturned"
class="card">

<div>

Not Returned

<h1>

<?= $not_returned ?>

</h1>

</div>

</a>

<a href="?page=damaged"
class="card">

<div>

Damaged Books

<h1>

<?= $damaged_books ?>

</h1>

</div>

</a>

<a href="?page=inventory"
class="card">

<div>

Inventory

</div>

</a>

<a href="?page=teacherbooks"
class="card">

<div>

Teacher Collections

</div>

</a>

</div>

<?php } ?>

<!-- REPORTS -->

<?php if(
$page == 'issued'
||
$page == 'returned'
||
$page == 'notreturned'
||
$page == 'damaged'
){ ?>

<div class="box">

<div class="back">

<a href="library_reports.php">

⬅ Back

</a>

</div>

<form method="GET">

<input type="hidden"
name="page"
value="<?= $page ?>">

<div class="form-top">

<select name="class" required>

<option value="">
Select Class
</option>

<option>Play Group</option>
<option>PP1</option>
<option>PP2</option>

<?php
for($i=1;$i<=9;$i++){

$grade = "Grade $i";

?>

<option
<?= $class==$grade?'selected':'' ?>>

<?= $grade ?>

</option>

<?php } ?>

</select>

<select name="term" required>

<option value="">
Select Term
</option>

<option>Term 1</option>
<option>Term 2</option>
<option>Term 3</option>

</select>

<button type="submit">

Generate Report

</button>

</div>

</form>

<?php

if($class != '' && $term != ''){

if($page == 'issued'){

$where = "";
$title = "Issued Books Report";

}

elseif($page == 'returned'){

$where =
"AND return_status='Returned'";

$title = "Returned Books Report";

}

elseif($page == 'notreturned'){

$where =
"AND return_status='Not Returned'";

$title = "Not Returned Books Report";

}

elseif($page == 'damaged'){

$where =
"AND condition_status='Bad'";

$title = "Damaged Books Report";

}

$date_query =
mysqli_fetch_assoc(
mysqli_query($conn, "

SELECT issue_date

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

LIMIT 1

")
);

$issue_date =
$date_query['issue_date'];

echo "

<div class='report-title'>

<h2>$title</h2>

Class: $class

<br>

Term: $term

<br>

Date: $issue_date

</div>

";

$query =
mysqli_query($conn, "

SELECT *

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

$where

ORDER BY student_name ASC

");

?>

<table>

<tr>

<th>Student</th>
<th>Book Name</th>
<th>Subject</th>
<th>Code</th>

<?php if($page == 'returned'){ ?>

<th>Returned Date</th>
<th>Condition</th>

<?php } ?>

<?php if($page == 'damaged'){ ?>

<th>Condition</th>

<?php } ?>

</tr>

<?php

while($row =
mysqli_fetch_assoc($query)){

?>

<tr>

<td>

<?= $row['student_name'] ?>

</td>

<td>

<?= $row['textbook_name'] ?>

</td>

<td>

<?= $row['subject'] ?>

</td>

<td>

<?= $row['textbook_code'] ?>

</td>

<?php if($page == 'returned'){ ?>

<td>

<?= $row['return_check_date'] ?>

</td>

<td class="
<?= $row['condition_status']
== 'Good'
? 'good'
: 'bad'
?>
">

<?= $row['condition_status'] ?>

</td>

<?php } ?>

<?php if($page == 'damaged'){ ?>

<td class="bad">

<?= $row['condition_status'] ?>

</td>

<?php } ?>

</tr>

<?php } ?>

</table>

<?php } ?>

</div>

<?php } ?>

<!-- INVENTORY -->

<?php if($page == 'inventory'){ ?>

<div class="box">

<div class="back">

<a href="library_reports.php">

⬅ Back

</a>

</div>

<h2>

Add Inventory

</h2>

<form method="POST">

<div class="form-top">

<select name="class" required
onchange="this.form.submit()">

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

<?php

if(isset($_POST['class'])){

$subjects =
getSubjects($_POST['class']);

?>

<select name="subject" required>

<option value="">
Select Subject
</option>

<?php

foreach($subjects as $subject){

?>

<option>

<?= $subject ?>

</option>

<?php } ?>

</select>

<?php } ?>

<input type="text"
name="book_type"
placeholder="Book Type">

<input type="number"
name="total_books"
placeholder="Number Of Books">

<button type="submit"
name="save_inventory">

Save Inventory

</button>

</div>

</form>

<table>

<tr>

<th>Class</th>
<th>Subject</th>
<th>Book Type</th>
<th>Total</th>
<th>Available</th>

</tr>

<?php

$inventory =
mysqli_query($conn, "

SELECT *

FROM library_inventory

ORDER BY class ASC

");

while($row =
mysqli_fetch_assoc($inventory)){

?>

<tr>

<td>

<?= $row['class'] ?>

</td>

<td>

<?= $row['subject'] ?>

</td>

<td>

<?= $row['book_type'] ?>

</td>

<td>

<?= $row['total_books'] ?>

</td>

<td>

<?= $row['available_books'] ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

<!-- TEACHER COLLECTION -->

<?php if($page == 'teacherbooks'){ ?>

<div class="box">

<div class="back">

<a href="library_reports.php">

⬅ Back

</a>

</div>

<h2>

Teacher Book Collection

</h2>

<form method="POST">

<div class="form-top">

<input type="text"
name="teacher_name"
placeholder="Teacher Name">

<select name="class" required>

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

<input type="text"
name="subject"
placeholder="Subject">

<input type="text"
name="book_type"
placeholder="Book Type">

<input type="number"
name="books_given"
placeholder="Books Given">

<input type="date"
name="date_given">

<button type="submit"
name="save_teacher_books">

Save

</button>

</div>

</form>

<table>

<tr>

<th>Teacher</th>
<th>Class</th>
<th>Subject</th>
<th>Book Type</th>
<th>Books Given</th>
<th>Date</th>

</tr>

<?php

$teachers =
mysqli_query($conn, "

SELECT *

FROM teacher_book_collection

ORDER BY id DESC

");

while($teacher =
mysqli_fetch_assoc($teachers)){

?>

<tr>

<td>

<?= $teacher['teacher_name'] ?>

</td>

<td>

<?= $teacher['class'] ?>

</td>

<td>

<?= $teacher['subject'] ?>

</td>

<td>

<?= $teacher['book_type'] ?>

</td>

<td>

<?= $teacher['books_given'] ?>

</td>

<td>

<?= $teacher['date_given'] ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

</div>

</body>
</html>