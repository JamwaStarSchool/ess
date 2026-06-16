<?php
session_start();
include('../../db_connect.php');

if(!isset($_SESSION['teacher_id'])){
    header("Location: ../login_signup.php");
    exit();
}

function getCBCGrade($marks){

    if($marks >= 90){
        return "EE2";
    }elseif($marks >= 75){
        return "EE1";
    }elseif($marks >= 50){
        return "ME2";
    }elseif($marks >= 40){
        return "ME1";
    }elseif($marks >= 30){
        return "AE2";
    }elseif($marks >= 20){
        return "AE1";
    }else{
        return "BE";
    }
}

$class = $_GET['class'] ?? '';
$term = $_GET['term'] ?? '';
$year = $_GET['year'] ?? '';
$selected_exams = $_GET['exam'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>ESS Report Cards</title>

<style>

body{
    background:#f4f4f4;
    font-family:"Times New Roman";
    margin:0;
    padding:20px;
}

.form-box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:5px;
    color:white;
    text-decoration:none;
    cursor:pointer;
}

.blue{
    background:#3498db;
}

.green{
    background:#27ae60;
}

.maroon{
    background:#800000;
}

.report-card{

    width:210mm;
    min-height:297mm;

    margin:auto;

    background:white;

    padding:15px;

    border:1px solid #ccc;

    page-break-after:always;
}

.header-flex{

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.logo{

    width:90px;
    height:90px;
}

.school-name{

    font-size:30px;

    color:#001f5c;

    font-weight:bold;

    text-align:center;
}

.motto{

    color:maroon;

    font-weight:bold;

    text-align:center;
}

.report-title{

    background:#001f5c;

    color:white;

    display:inline-block;

    padding:10px 20px;

    border-radius:5px;

    margin-top:10px;
}

.info-table,
.results-table{

    width:100%;

    border-collapse:collapse;

    margin-top:15px;
}

.info-table td,
.results-table td,
.results-table th{

    border:1px solid #999;

    padding:8px;
}

.results-table th{

    background:#001f5c;

    color:white;
}

.subject{

    font-weight:bold;

    text-align:left;
}

.grade{

    color:darkorange;

    font-weight:bold;
}

.legend{

    display:grid;

    grid-template-columns:repeat(7,1fr);

    gap:5px;

    margin-top:20px;
}

.legend div{

    border:1px solid #999;

    padding:10px;

    text-align:center;
}

.remark-box{

    border:1px solid #999;

    padding:15px;

    margin-top:20px;
}

.signature{

    display:flex;

    justify-content:space-between;

    margin-top:30px;
}

.footer{

    text-align:center;

    margin-top:30px;
}

@media print{

    .no-print{
        display:none;
    }

    body{
        background:white;
        padding:0;
    }

    @page{
        size:A4 portrait;
        margin:10mm;
    }
}

</style>
</head>
<body>

<div class="form-box no-print">

<a href="../dashboard.php" class="btn blue">
⬅ Back
</a>

<button onclick="window.print()" class="btn green">
🖨 Print / Save PDF
</button>

<h2>ESS CBC Report Cards</h2>

<form method="GET">

<select name="class" required>

<option value="">Select Class</option>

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
<option value="">Select Term</option>
<option>Term 1</option>
<option>Term 2</option>
<option>Term 3</option>
</select>

<input
type="number"
name="year"
placeholder="Year"
required>

<button class="btn maroon" type="submit">
Load Exams
</button>

<?php

if(
isset($_GET['class']) &&
isset($_GET['term']) &&
isset($_GET['year'])
){

$class = $_GET['class'];
$term = $_GET['term'];
$year = $_GET['year'];

$exam_query = mysqli_query($conn,

"SELECT DISTINCT exam_name

FROM results

WHERE class='$class'

AND term='$term'

AND year='$year'

ORDER BY exam_name ASC");

?>

<hr>

<h3>

Select Exams To Include In Report Card

</h3>

<?php

while($exam = mysqli_fetch_assoc($exam_query)){

?>

<label style="margin-right:20px;">

<input
type="checkbox"
name="exam[]"
value="<?= $exam['exam_name'] ?>">

<?= $exam['exam_name'] ?>

</label>

<?php

}

?>

<br><br>

<button
type="submit"
class="btn green">

Generate Whole Class Report Cards

</button>

<?php

}

?>

</form>

</div>

<?php

if(
$class &&
$term &&
$year &&
count($selected_exams) > 0
){

$students = mysqli_query($conn,

"SELECT * FROM students
WHERE class='$class'
ORDER BY student_name ASC");

while($student =
mysqli_fetch_assoc($students)){

$teacher_query = mysqli_query($conn,

"SELECT name
FROM teachers
WHERE class_incharge='$class'
OR class_teach='$class'
LIMIT 1");

$class_teacher = "Not Assigned";

if(mysqli_num_rows($teacher_query)>0){

    $teacher =
    mysqli_fetch_assoc($teacher_query);

    $class_teacher =
$teacher['name'];
}

?>

<div class="report-card">

<div class="header">

<div class="header-flex">

<img
src="../../uploads/yian_logo.png"
class="logo">

<div>

<div class="school-name">

YIAN STAR SCHOOL

</div>

<div class="motto">

Excellence Through Education

</div>

<div class="report-title">

CBC LEARNER PROGRESS REPORT

</div>

</div>

<img
src="../../uploads/yian_logo.png"
class="logo">

</div>

</div>

<table class="info-table">

<tr>

<td>

<b>Assessment No:</b>

<?= $student['assessment_no'] ?>

</td>

<td>

<b>Learner Name:</b>

<?= $student['student_name'] ?>

</td>

<td>

<b>Gender:</b>

<?= $student['gender'] ?>

</td>

</tr>

<tr>

<td>

<b>Class:</b>

<?= $student['class'] ?>

</td>

<td>

<b>Stream:</b>

<?= $student['stream'] ?: '-' ?>

</td>

<td>

<b>Term:</b>

<?= $term ?>

</td>

</tr>

<tr>

<td>

<b>Year:</b>

<?= $year ?>

</td>

<td colspan="2">

<b>Class Teacher:</b>

<?= $class_teacher ?>

</td>

</tr>

</table>

<br>

<table class="results-table">

<tr>

<th>

Learning Area

</th>

<?php

foreach($selected_exams as $exam){

echo "<th>$exam</th>";
}

?>

<th>

Average

</th>

<th>

Rubric

</th>

</tr>
<?php

$subjects = [

'Mathematics',
'English',
'Kiswahili',
'CRE',
'Science_and_Technology',
'Agriculture_and_Nutrition',
'Social_Studies',
'Creative_Arts_and_Sports'

];

$overall_total = 0;
$overall_count = 0;

foreach($subjects as $subject){

echo "<tr>";

echo "<td class='subject'>";

echo str_replace('_',' ',$subject);

echo "</td>";

$subject_total = 0;
$exam_count = 0;

foreach($selected_exams as $exam){

$result_query = mysqli_query($conn,

"SELECT *

FROM results

WHERE student_id='".$student['id']."'

AND class='$class'

AND term='$term'

AND year='$year'

AND exam_name='$exam'

LIMIT 1");

$mark = 0;

if(mysqli_num_rows($result_query)>0){

$result =
mysqli_fetch_assoc($result_query);

$mark =
$result[$subject] ?? 0;
}

echo "<td>$mark</td>";

$subject_total += $mark;
$exam_count++;

}

$average = 0;

if($exam_count > 0){

$average =
round($subject_total / $exam_count);
}

$rubric =
getCBCGrade($average);

echo "<td>$average</td>";

echo "<td class='grade'>$rubric</td>";

echo "</tr>";

$overall_total += $average;
$overall_count++;

}

$final_average = 0;

if($overall_count > 0){

$final_average =
round($overall_total / $overall_count);
}

if($final_average >= 90){

$remark =
"Outstanding Performance";

}
elseif($final_average >= 75){

$remark =
"Very Good Performance";

}
elseif($final_average >= 50){

$remark =
"Meeting Expectations";

}
elseif($final_average >= 40){

$remark =
"Approaching Expectations";

}
else{

$remark =
"Needs Improvement";

}

?>

</table>

<div class="legend">

<div>EE2<br>90-100</div>

<div>EE1<br>75-89</div>

<div>ME2<br>50-74</div>

<div>ME1<br>40-49</div>

<div>AE2<br>30-39</div>

<div>AE1<br>20-29</div>

<div>BE<br>0-19</div>

</div>

<div class="remark-box">

<b>Overall Average:</b>

<?= $final_average ?>%

<br><br>

<b>Teacher Remarks:</b>

<?= $remark ?>

</div>

<div class="signature">

<div>

Parent / Guardian Signature

<br><br><br>

_____________________

</div>

<div>

School Stamp

<br><br><br>

_____________________

</div>

</div>

<div class="footer">

<b>Excellent School System (ESS)</b>

<br>

CBC Learner Progress Report

</div>

</div>

<?php

} // end student loop

} // end main report generation

?>

</body>

</html>

