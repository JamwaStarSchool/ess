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
            'English',
            'Reading',
            'Kiswahili',
            'Kusoma',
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
SAVE RESULTS
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_results'])){

    $class =
    $_POST['class'];

    $term =
    $_POST['term'];

    $year =
    $_POST['year'];

    $exam_name =
    $_POST['exam_name'];

    $students =
    mysqli_query($conn,

    "SELECT * FROM students
    WHERE class='$class'");

    while($student =
    mysqli_fetch_assoc($students)){

        $student_id =
        $student['id'];

        $subjects =
        getSubjectsByClass($class);

        $data = [];

        foreach($subjects as $subject){

            $data[$subject] =

            $_POST[$subject][$student_id]
            ?? 0;
        }

        /*
        ------------------------------------------------------------
        LOWER PRIMARY TOTALS
        ------------------------------------------------------------
        */

        $english_total = 0;
        $jumla_total = 0;

        if(in_array($class,['Grade 1','Grade 2','Grade 3'])){

            $english_total =

            $data['English']
            +
            $data['Reading'];

            $jumla_total =

            $data['Kiswahili']
            +
            $data['Kusoma'];
        }

        /*
        ------------------------------------------------------------
        TOTAL
        ------------------------------------------------------------
        */

        $total = array_sum($data)

        + $english_total

        + $jumla_total;

        $average =
        round(

        $total /
        count($subjects),

        2

        );

        /*
        ------------------------------------------------------------
        INSERT
        ------------------------------------------------------------
        */

        mysqli_query($conn,

        "INSERT INTO results(

        student_id,
        class,
        term,
        year,
        exam_name,

        Number_Work,
        Language,
        Environmental,
        Creative,
        Literacy,

        Mathematics,
        English,
        Reading,
        English_Total,

        Kiswahili,
        Kusoma,
        Jumla_Total,

        Ila,
        CRE,

        Science_and_Technology,
        Agriculture_and_Nutrition,
        Social_Studies,
        Creative_Arts_and_Sports,

        Integrated_Science,
        Agriculture,
        Pretechnical_Studies,

        total,
        average

        )

        VALUES(

        '$student_id',
        '$class',
        '$term',
        '$year',
        '$exam_name',

        '".($data['Number_Work'] ?? 0)."',
        '".($data['Language'] ?? 0)."',
        '".($data['Environmental'] ?? 0)."',
        '".($data['Creative'] ?? 0)."',
        '".($data['Literacy'] ?? 0)."',

        '".($data['Mathematics'] ?? 0)."',
        '".($data['English'] ?? 0)."',
        '".($data['Reading'] ?? 0)."',
        '$english_total',

        '".($data['Kiswahili'] ?? 0)."',
        '".($data['Kusoma'] ?? 0)."',
        '$jumla_total',

        '".($data['Ila'] ?? 0)."',
        '".($data['CRE'] ?? 0)."',

        '".($data['Science_and_Technology'] ?? 0)."',
        '".($data['Agriculture_and_Nutrition'] ?? 0)."',
        '".($data['Social_Studies'] ?? 0)."',
        '".($data['Creative_Arts_and_Sports'] ?? 0)."',

        '".($data['Integrated_Science'] ?? 0)."',
        '".($data['Agriculture'] ?? 0)."',
        '".($data['Pretechnical_Studies'] ?? 0)."',

        '$total',
        '$average'
        )");
    }

    $success =
    "Results uploaded successfully.";
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Upload CBC Results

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

input[type=number]{

    width:70px;
}

.success{

    background:#d4edda;

    color:#155724;

    padding:10px;

    margin-bottom:15px;

    border-radius:5px;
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

</style>

</head>

<body>

<div class="card">

<a href="../dashboard.php"
class="back-btn">

⬅ Back

</a>

<h2>

📘 Upload CBC Results

</h2>

<?php

if(isset($success)){

echo "<div class='success'>$success</div>";
}

?>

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
Term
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

Load Students

</button>

</form>

<?php

if(

isset($_GET['class'])
&&
isset($_GET['term'])
&&
isset($_GET['year'])
&&
isset($_GET['exam_name'])

){

$class =
$_GET['class'];

$term =
$_GET['term'];

$year =
$_GET['year'];

$exam_name =
$_GET['exam_name'];

$subjects =
getSubjectsByClass($class);

$students =
mysqli_query($conn,

"SELECT * FROM students
WHERE class='$class'");

?>

<form method="POST">

<input
type="hidden"
name="class"
value="<?= $class ?>">

<input
type="hidden"
name="term"
value="<?= $term ?>">

<input
type="hidden"
name="year"
value="<?= $year ?>">

<input
type="hidden"
name="exam_name"
value="<?= $exam_name ?>">

<table>

<tr>

<th>Student</th>

<?php

foreach($subjects as $subject){

echo "<th>".
str_replace('_',' ',$subject).
"</th>";
}

?>

</tr>

<?php

while($student =
mysqli_fetch_assoc($students)){

echo "<tr>";

echo "<td>".
$student['student_name'].
"</td>";

foreach($subjects as $subject){

?>

<td>

<input
type="number"
name="<?= $subject ?>[<?= $student['id'] ?>]"
min="0"
max="100">

</td>

<?php

}

echo "</tr>";
}

?>

</table>

<br>

<button
type="submit"
name="save_results">

Save Results

</button>

</form>

<?php } ?>

</div>

</body>
</html>
```
