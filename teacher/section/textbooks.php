<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../login_signup.php");
    exit();
}

function getSubjects($class){

    if (in_array($class,
    ['Play Group','PP1','PP2'])) {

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
    ['Grade 1','Grade 2','Grade 3'])) {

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
    ['Grade 4','Grade 5','Grade 6'])) {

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
    ['Grade 7','Grade 8','Grade 9'])) {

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

/*
|--------------------------------------------------------------------------
SAVE BOOKS
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_books'])){

    $issue_date = $_POST['issue_date'];
    $term = $_POST['term'];
    $year = date('Y');

    foreach($_POST['student_id'] as $key => $student_id){

        $student_name =
        $_POST['student_name'][$key];

        $class =
        $_POST['class'][$key];

        if(isset($_POST['subjects'][$student_id])){

            foreach($_POST['subjects'][$student_id] as $subject){

                if(!in_array($subject,
                getSubjects($class))){

                    continue;
                }

                $book_name =
                trim(
                $_POST['textbook_name'][$student_id][$subject]
                );

                $book_code =
                trim(
                $_POST['textbook_code'][$student_id][$subject]
                );

                if(

                !empty($book_name)

                &&

                !empty($book_code)

                ){

                    /*
                    ------------------------------------
                    BLOCK DUPLICATE CODES
                    SAME CLASS
                    SAME TERM
                    SAME YEAR
                    DIFFERENT STUDENTS
                    ------------------------------------
                    */

                    $duplicate_code =
                    mysqli_query($conn, "

                    SELECT *

                    FROM textbooks_issued

                    WHERE textbook_code='$book_code'

                    AND class='$class'

                    AND student_id != '$student_id'

                    AND term='$term'

                    AND year='$year'

                    ");

                    if(mysqli_num_rows($duplicate_code) > 0){

                        continue;
                    }

                    /*
                    ------------------------------------
                    CHECK EXISTING SUBJECT
                    ------------------------------------
                    */

                    $check =
                    mysqli_query($conn, "

                    SELECT *

                    FROM textbooks_issued

                    WHERE student_id='$student_id'

                    AND subject='$subject'

                    AND term='$term'

                    AND year='$year'

                    ");

                    if(mysqli_num_rows($check) == 0){

                        mysqli_query($conn, "

                        INSERT INTO textbooks_issued(

                        student_id,
                        student_name,
                        class,
                        term,
                        year,
                        subject,
                        textbook_name,
                        textbook_code,
                        issue_date

                        )

                        VALUES(

                        '$student_id',
                        '$student_name',
                        '$class',
                        '$term',
                        '$year',
                        '$subject',
                        '$book_name',
                        '$book_code',
                        '$issue_date'

                        )

                        ");

                    } else {

                        mysqli_query($conn, "

                        UPDATE textbooks_issued

                        SET

                        textbook_name='$book_name',

                        textbook_code='$book_code',

                        issue_date='$issue_date'

                        WHERE

                        student_id='$student_id'

                        AND subject='$subject'

                        AND term='$term'

                        AND year='$year'

                        ");
                    }
                }
            }
        }
    }

    echo "
    <script>

    alert('Books Saved Successfully');

    window.location.href='textbooks.php?page=issue';

    </script>
    ";
}

/*
|--------------------------------------------------------------------------
SAVE RETURNS
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_returns'])){

    $return_date =
    $_POST['return_date'];

    foreach($_POST['return_status']
    as $id => $status){

        $condition =
        $_POST['condition_status'][$id];

        mysqli_query($conn, "

        UPDATE textbooks_issued

        SET

        return_status='$status',

        condition_status='$condition',

        return_check_date='$return_date'

        WHERE id='$id'

        ");
    }

    echo "
    <script>

    alert('Returns Saved Successfully');

    window.location.href='textbooks.php?page=return';

    </script>
    ";
}

$page = $_GET['page'] ?? '';

?>

<!DOCTYPE html>
<html>
<head>

<title>Library Management</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

header{
    background:#800000;
    color:white;
    text-align:center;
    padding:20px;
    font-size:28px;
    font-weight:bold;
}

.container{
    width:98%;
    margin:auto;
    margin-top:20px;
}

.cards{
    display:flex;
    gap:20px;
    justify-content:center;
    flex-wrap:wrap;
    margin-top:40px;
}

.card{
    width:250px;
    height:150px;
    background:#800000;
    color:white;
    text-decoration:none;
    border-radius:15px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    font-weight:bold;
    transition:0.3s;
}

.card:hover{
    background:#a52a2a;
    transform:scale(1.05);
}

.form-box{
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
    padding:8px;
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
    font-size:12px;
}

th{
    background:#800000;
    color:white;
    padding:8px;
}

td{
    border:1px solid #ddd;
    padding:5px;
    text-align:center;
}

.subject-box{
    min-width:180px;
}

.subject-box input{
    width:95%;
    margin-top:3px;
}

.global-box{
    margin-top:20px;
    background:#f1f1f1;
    padding:15px;
    border-radius:10px;
}

.back-btn{
    margin-bottom:20px;
}

.back-btn a{
    background:#3498db;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

.stats-box{
    background:#f1f1f1;
    padding:15px;
    border-radius:10px;
    margin-top:20px;
    line-height:2;
    font-size:18px;
}

</style>

<script>

function fillAllBookNames(){

    let name =
    document.getElementById(
    'globalBookName'
    ).value;

    let inputs =
    document.getElementsByClassName(
    'bookName'
    );

    for(let i=0;i<inputs.length;i++){

        inputs[i].value = name;
    }
}

function markAllIssued(){

    let checks =
    document.getElementsByClassName(
    'issueCheck'
    );

    for(let i=0;i<checks.length;i++){

        checks[i].checked = true;
    }
}

function generateCodes(input){

    let row =
    input.closest('tr');

    let prefix =
    input.value.toUpperCase();

    let codes =
    row.querySelectorAll('.bookCode');

    codes.forEach(function(code){

        code.value = prefix;

    });
}

</script>

</head>

<body>

<header>

📚 Library Management System

</header>

<div class="container">

<?php if($page == ''){ ?>

<div class="cards">

<a href="?page=issue"
class="card">

📖 Issue Books

</a>

<a href="?page=return"
class="card">

📥 Return Books

</a>

</div>

<?php } ?>

<!-- ISSUE BOOKS -->

<?php if($page == 'issue'){ ?>

<div class="form-box">

<div class="back-btn">

<a href="textbooks.php">

⬅ Back

</a>

</div>

<form method="GET">

<input type="hidden"
name="page"
value="issue">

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
echo "<option>Grade $i</option>";
}
?>

</select>

<select name="term" required>

<option value="">
Select Term
</option>

<option>Term 1</option>
<option>Term 2</option>
<option>Term 3</option>

</select>

<input type="date"
name="date"
value="<?= date('Y-m-d') ?>">

<button type="submit">

Load Students

</button>

</div>

</form>

<?php

if(isset($_GET['class'])){

$class = $_GET['class'];
$term = $_GET['term'];

$subjects =
getSubjects($class);

$existing_books = [];

$existing_query =
mysqli_query($conn, "

SELECT *

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

");

while($existing =
mysqli_fetch_assoc($existing_query)){

    $existing_books
    [$existing['student_id']]
    [$existing['subject']]
    =
    $existing;
}

$students =
mysqli_query($conn, "

SELECT *

FROM students

WHERE class='$class'

ORDER BY student_name ASC

");

?>

<form method="POST">

<input type="hidden"
name="issue_date"
value="<?= $_GET['date'] ?>">

<input type="hidden"
name="term"
value="<?= $term ?>">

<div class="global-box">

<input type="text"
id="globalBookName"
placeholder="Book Name For All">

<button type="button"
onclick="fillAllBookNames()">

Fill All Names

</button>

<button type="button"
onclick="markAllIssued()">

Mark All Issued

</button>

</div>

<table>

<tr>

<th>Student Name</th>

<?php

foreach($subjects as $subject){

echo "<th>$subject</th>";
}

?>

</tr>

<?php

while($student =
mysqli_fetch_assoc($students)){

?>

<tr>

<td>

<?= $student['student_name'] ?>

<br><br>

<input type="text"
placeholder="Student Code"
class="studentCode"
onkeyup="generateCodes(this)">

<input type="hidden"
name="student_id[]"
value="<?= $student['id'] ?>">

<input type="hidden"
name="student_name[]"
value="<?= $student['student_name'] ?>">

<input type="hidden"
name="class[]"
value="<?= $student['class'] ?>">

</td>

<?php

foreach($subjects as $subject){

?>

<td class="subject-box">

<input type="checkbox"
class="issueCheck"
name="subjects[<?= $student['id'] ?>][]"
value="<?= $subject ?>"

<?= isset(
$existing_books
[$student['id']]
[$subject]
)
? 'checked'
: ''
?>

>

<input type="text"
class="bookName"
placeholder="Book Name"

name="textbook_name[<?= $student['id'] ?>][<?= $subject ?>]"

value="<?= isset(
$existing_books
[$student['id']]
[$subject]
)

? $existing_books
[$student['id']]
[$subject]
['textbook_name']

: ''

?>"
>

<input type="text"
class="bookCode"
placeholder="Book Code"

name="textbook_code[<?= $student['id'] ?>][<?= $subject ?>]"

value="<?= isset(
$existing_books
[$student['id']]
[$subject]
)

? $existing_books
[$student['id']]
[$subject]
['textbook_code']

: ''

?>"
>

</td>

<?php } ?>

</tr>

<?php } ?>

</table>

<br>

<button type="submit"
name="save_books">

Save Books

</button>

</form>

<?php } ?>

</div>

<?php } ?>

<!-- RETURN BOOKS -->

<?php if($page == 'return'){ ?>

<div class="form-box">

<div class="back-btn">

<a href="textbooks.php">

⬅ Back

</a>

</div>

<form method="GET">

<input type="hidden"
name="page"
value="return">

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
echo "<option>Grade $i</option>";
}
?>

</select>

<select name="term" required>

<option value="">
Select Term
</option>

<option>Term 1</option>
<option>Term 2</option>
<option>Term 3</option>

</select>

<input type="date"
name="date"
value="<?= date('Y-m-d') ?>">

<button type="submit">

Load Books

</button>

</div>

</form>

<?php

if(isset($_GET['class'])){

$class = $_GET['class'];
$term = $_GET['term'];

$total_books =
mysqli_fetch_assoc(
mysqli_query($conn, "

SELECT COUNT(*) as total

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

")
)['total'];

$returned_books =
mysqli_fetch_assoc(
mysqli_query($conn, "

SELECT COUNT(*) as total

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

AND return_status='Returned'

")
)['total'];

$remaining_books =
$total_books - $returned_books;

?>

<div class="stats-box">

<b>Total Issued:</b>

<?= $total_books ?>

<br>

<b style='color:green;'>

Returned:

<?= $returned_books ?>

</b>

<br>

<b style='color:red;'>

Remaining:

<?= $remaining_books ?>

</b>

</div>

<?php

$query =
mysqli_query($conn, "

SELECT *

FROM textbooks_issued

WHERE class='$class'

AND term='$term'

ORDER BY

CASE
WHEN return_status='Not Returned'
THEN 0
ELSE 1
END,

student_name ASC

");

?>

<form method="POST">

<input type="hidden"
name="return_date"
value="<?= $_GET['date'] ?>">

<table>

<tr>

<th>Student</th>
<th>Subject</th>
<th>Book</th>
<th>Code</th>
<th>Current Status</th>
<th>Update Status</th>
<th>Condition</th>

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

<?= $row['subject'] ?>

</td>

<td>

<?= $row['textbook_name'] ?>

</td>

<td>

<?= $row['textbook_code'] ?>

</td>

<td>

<?php if($row['return_status'] == 'Returned'){ ?>

<span style="
color:green;
font-weight:bold;
">

Returned

</span>

<?php } else { ?>

<span style="
color:red;
font-weight:bold;
">

Not Returned

</span>

<?php } ?>

</td>

<td>

<select
name="return_status[<?= $row['id'] ?>]">

<option
value="Returned"
selected>

Returned

</option>

<option
value="Not Returned">

Not Returned

</option>

</select>

</td>

<td>

<select
name="condition_status[<?= $row['id'] ?>]">

<option
value="Good"
selected>

Good

</option>

<option
value="Bad">

Bad

</option>

</select>

</td>

</tr>

<?php } ?>

</table>

<br>

<button type="submit"
name="save_returns">

Save Returns

</button>

</form>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>