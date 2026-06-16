<?php
session_start();

include('../../db_connect.php');

if(!isset($_SESSION['teacher_id'])){

    header('Location: ../login_signup.php');
    exit();
}

/*
|--------------------------------------------------------------------------
SUBJECTS
|--------------------------------------------------------------------------
*/

function getSubjectsByClass($class){

    if(in_array($class,['Play Group','PP1'])){

        return [

            'Number_Work',
            'Language',
            'Environmental',
            'Creative',
            'CRE',
            'Literacy'
        ];
    }

    elseif($class == 'PP2'){

        return [

            'Number_Work',
            'Language',
            'Environmental',
            'Creative',
            'CRE',
            'Literacy',
            'Kiswahili'
        ];
    }

    elseif(in_array($class,['Grade 1','Grade 2','Grade 3'])){

        return [

            'Mathematics',
            'English_Total',
            'Jumla_Total',
            'Ila',
            'CRE'
        ];
    }

    elseif(in_array($class,['Grade 4','Grade 5','Grade 6'])){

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

    else{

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
}

/*
|--------------------------------------------------------------------------
CBC GRADE
|--------------------------------------------------------------------------
*/

function getCBCGrade($marks){

    if($marks >= 90){

        return "EE2";
    }

    elseif($marks >= 75){

        return "EE1";
    }

    elseif($marks >= 50){

        return "ME2";
    }

    elseif($marks >= 40){

        return "ME1";
    }

    elseif($marks >= 30){

        return "AE2";
    }

    elseif($marks >= 20){

        return "AE1";
    }

    else{

        return "BE";
    }
}

$class =
$_GET['class'] ?? '';

$term =
$_GET['term'] ?? '';

$year =
$_GET['year'] ?? '';

$exam_name =
$_GET['exam_name'] ?? '';

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

View CBC Results

</title>

<style>

body{

    font-family:Arial;

    background:#f4f6f9;

    margin:0;

    padding:20px;
}

.card{

    background:white;

    padding:20px;

    border-radius:10px;

    box-shadow:
    0 0 10px rgba(0,0,0,0.1);
}

h2{

    color:#800000;
}

select,
input{

    padding:10px;

    border:1px solid #ccc;

    border-radius:5px;

    margin:5px;
}

button{

    background:#800000;

    color:white;

    border:none;

    padding:10px 20px;

    border-radius:5px;

    cursor:pointer;
}

.back-btn{

    background:#3498db;

    color:white;

    padding:10px 15px;

    border-radius:5px;

    text-decoration:none;

    display:inline-block;

    margin-bottom:15px;
}

.print-btn{

    background:green;

    margin-top:10px;

    margin-right:10px;
}

.download-btn{

    background:#3498db;
}

table{

    width:100%;

    border-collapse:collapse;

    margin-top:20px;
}

th,td{

    border:1px solid #ccc;

    padding:6px;

    text-align:center;

    font-size:12px;
}

th{

    background:#800000;

    color:white;
}

.student-name{

    text-align:left;

    font-weight:bold;
}

.grade{

    color:#800000;

    font-weight:bold;

    margin-left:6px;
}

.summary{

    background:#f8f9fa;

    padding:15px;

    border-radius:8px;

    margin-top:20px;
}

@media print{

    body{

        background:white;
        padding:0;
    }

    .no-print{

        display:none;
    }

    *{

        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    @page{

        size:A4 landscape;
        margin:10mm;
    }
}

</style>

</head>

<body>

<div class="card">

<div class="no-print">

<a href="../dashboard.php"
class="back-btn">

⬅ Back

</a>

<h2>

📊 CBC Results

</h2>

<form method="GET">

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

<input
type="number"
name="year"
placeholder="Year"
required>

<input
type="text"
name="exam_name"
placeholder="Exam Name"
required>

<button type="submit">

Load Results

</button>

</form>

</div>

<?php

if($class
&& $term
&& $year
&& $exam_name){

$subjects =
getSubjectsByClass($class);

$query =
mysqli_query($conn,

"SELECT r.*, s.student_name

FROM results r

JOIN students s
ON r.student_id = s.id

WHERE r.class='$class'

AND r.term='$term'

AND r.year='$year'

AND r.exam_name='$exam_name'

ORDER BY r.total DESC");

?>

<h3>

<?= $class ?>

-

<?= $exam_name ?>

(<?= $term ?> <?= $year ?>)

</h3>

<button
onclick="window.print()"
class="print-btn no-print">

🖨 Print

</button>

<button
onclick="downloadPDF()"
class="download-btn no-print">

⬇ Download PDF

</button>

<table>

<tr>

<th>Position</th>

<th>Student Name</th>

<?php

foreach($subjects as $subject){

    if($subject == 'English_Total'){

        $display = 'English';

    }

    elseif($subject == 'Jumla_Total'){

        $display = 'Kiswahili';

    }

    else{

        $display =
        str_replace('_',' ',$subject);
    }

    echo "<th>$display</th>";
}

?>

<th>Total</th>

<th>Average</th>

</tr>

<?php

$position = 1;

while($row =
mysqli_fetch_assoc($query)){

echo "<tr>";

echo "<td>$position</td>";

echo "

<td class='student-name'>

".$row['student_name']."

</td>

";

foreach($subjects as $subject){

$mark =
$row[$subject] ?? 0;

$grade =
getCBCGrade($mark);

echo "

<td>

$mark

<span class='grade'>

$grade

</span>

</td>

";
}

echo "

<td>

".$row['total']."

</td>

";

echo "

<td>

".$row['average']."

</td>

";

echo "</tr>";

$position++;
}

?>

</table>

<div class="summary">

<h3>

📘 Exam Summary

</h3>

<p>

<strong>Class:</strong>

<?= $class ?>

</p>

<p>

<strong>Exam:</strong>

<?= $exam_name ?>

</p>

<p>

<strong>Academic Year:</strong>

<?= $year ?>

</p>

</div>

<?php } ?>

</div>

<script>

function downloadPDF(){

    window.print();
}

</script>

</body>
</html>
```
