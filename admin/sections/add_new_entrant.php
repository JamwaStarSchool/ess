<?php
session_start();

include('../../db_connect.php');

if (!isset($_SESSION['teacher_id'])) {

    header('Location: ../login_signup.php');
    exit();
}

/*
|--------------------------------------------------------------------------
ADD STUDENT
|--------------------------------------------------------------------------
*/

if (isset($_POST['add_student'])) {

    $assessment_no = mysqli_real_escape_string(
    $conn,
    $_POST['assessment_no'] ?? ''
);

$stream = mysqli_real_escape_string(
    $conn,
    $_POST['stream'] ?? ''
);


    $student_name = mysqli_real_escape_string(
        $conn,
        $_POST['student_name']
    );

    $gender = $_POST['gender'];

    $class = $_POST['class'];

    $parent_phone = mysqli_real_escape_string(
        $conn,
        $_POST['parent_phone']
    );

    mysqli_query($conn,

        "INSERT INTO students
        (
        assessment_no,
        student_name,
        gender,
        class,
        stream,
        parent_phone
        )

        VALUES
        (
        '$assessment_no',
        '$student_name',
        '$gender',
        '$class',
        '$stream',
        '$parent_phone'
        )"

    );

    header("Location: add_new_entrant.php?success=1");
    exit();
}

/*
|--------------------------------------------------------------------------
DELETE STUDENT
|--------------------------------------------------------------------------
*/

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM students WHERE id='$id'"
    );

    header("Location: add_new_entrant.php?deleted=1");
    exit();
}

/*
|--------------------------------------------------------------------------
EDIT STUDENT
|--------------------------------------------------------------------------
*/

if (isset($_POST['edit_student'])) {

    $id = intval($_POST['id']);

    $assessment_no = mysqli_real_escape_string(
        $conn,
        $_POST['assessment_no']
    );

    $student_name = mysqli_real_escape_string(
        $conn,
        $_POST['student_name']
    );

    $gender = $_POST['gender'];

    $class = $_POST['class'];

    $parent_phone = mysqli_real_escape_string(
        $conn,
        $_POST['parent_phone']
    );

    mysqli_query($conn,

        "UPDATE students SET

        assessment_no='$assessment_no',
        student_name='$student_name',
        gender='$gender',
        class='$class',
        stream='$stream',
        parent_phone='$parent_phone'

        WHERE id='$id'"

    );

    header("Location:add_new_entrant.php?updated=1");
    exit();
}

$current_class =
$_GET['view_class'] ?? '';

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Students Management

</title>

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f7f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1000px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#800000;
}

form input,
form select{

    width:100%;

    padding:12px;

    margin-top:5px;

    margin-bottom:15px;

    border:1px solid #ccc;

    border-radius:6px;
}

form input[type='submit']{

    background:#800000;

    color:white;

    font-weight:bold;

    cursor:pointer;
}

table{

    width:100%;

    border-collapse:collapse;

    margin-top:30px;
}

th,td{

    padding:10px;

    border:1px solid #ccc;

    text-align:center;
}

th{

    background:#5a189a;

    color:white;
}

.success{

    background:#d4edda;

    padding:12px;

    margin-bottom:20px;

    border-left:6px solid green;
}

.card-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;

    margin-top:30px;
}

.menu-card{

    background:#0077b6;

    color:white;

    padding:40px;

    text-align:center;

    border-radius:12px;

    text-decoration:none;

    font-size:22px;

    font-weight:bold;

    transition:0.3s;
}

.menu-card:hover{

    transform:translateY(-5px);

    background:#023e8a;
}

.class-card{

    background:#5a189a;

    color:white;

    padding:20px;

    text-align:center;

    border-radius:10px;

    text-decoration:none;

    font-weight:bold;

    transition:0.3s;
}

.class-card:hover{

    background:#3c096c;
}

.back-btn{

    display:inline-block;

    background:#3498db;

    color:white;

    padding:6px 12px;

    border-radius:5px;

    text-decoration:none;

    font-weight:bold;

    margin-right:10px;

    margin-bottom:10px;
}

.edit-btn{

    background:#3498db;

    color:white;

    padding:6px 12px;

    border-radius:5px;

    text-decoration:none;
}

.delete-btn{

    background:#e74c3c;

    color:white;

    padding:6px 12px;

    border-radius:5px;

    text-decoration:none;
}

.action-bar{
    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container">

<div class="action-bar">

<a href="../dashboard.php"
class="back-btn">

⬅ Dashboard

</a>

<a href="add_new_entrant.php"
class="back-btn">

🏠 Main Menu

</a>

<a href="add_new_entrant.php?action=classes"
class="back-btn">

🏫 Classes

</a>

<a href="add_new_entrant.php?action=add"
class="back-btn">

➕ Add Student

</a>

</div>
<a href="add_new_entrant.php?action=add">
class="back-btn">

➕ Add Student

</a>

</div>

<?php

if(isset($_GET['success'])){

echo "

<div class='success'>

✅ Student Added Successfully!

</div>

";
}

if(isset($_GET['updated'])){

echo "

<div class='success'>

✅ Student Updated Successfully!

</div>

";
}

if(isset($_GET['deleted'])){

echo "

<div class='success'>

✅ Student Deleted Successfully!

</div>

";
}

?>

<?php

if(
!isset($_GET['action']) &&
!isset($_GET['view_class']) &&
!isset($_GET['edit'])
):

?>

<h2>

👨‍🎓 Students Management

</h2>

<div class="card-grid">

<a href="add_new_entrant.php?action=add"
class="menu-card">


➕ Add Student

</a>

<a href="add_new_entrant.php?action=classes"
class="menu-card">

🏫 View Classes

</a>

</div>

<?php endif; ?>

<?php

if(
isset($_GET['action']) &&
$_GET['action'] == 'add'
):

?>

<h2>

➕ Add New Student

</h2>

<form method="POST">

<label>

Assessment Number

</label>

<input
type="text"
name="assessment_no">

<label>

Stream

</label>

<input
type="text"
name="stream"
placeholder="Optional">
<label>

Student Name

</label>

<input
type="text"
name="student_name"
required>

<label>

Gender

</label>

<select name="gender" required>

<option value="">
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

</select>

<label>

Class

</label>

<select name="class" required>

<option value="">
Select Class
</option>

<option value="Play Group">
Play Group
</option>

<option value="PP1">
PP1
</option>

<option value="PP2">
PP2
</option>

<?php

for($i=1;$i<=9;$i++){

echo "

<option value='Grade $i'>

Grade $i

</option>

";
}

?>

</select>

<label>

Parent Phone

</label>

<input
type="text"
name="parent_phone"
required>

<input
type="submit"
name="add_student"
value="Save Student">

</form>

<?php endif; ?>

<?php

if(
isset($_GET['action']) &&
$_GET['action'] == 'classes'
):

?>

<h2>

🏫 School Classes

</h2>

<div class="card-grid">

<?php

$classes = [

'Play Group',
'PP1',
'PP2'

];

for($i=1;$i<=9;$i++){

$classes[] = "Grade $i";
}

foreach($classes as $class){

$countQuery =
mysqli_query($conn,

"SELECT COUNT(*) as total

FROM students

WHERE class='$class'");

$countData =
mysqli_fetch_assoc($countQuery);

echo "

<a href='add_new_entrant.php?view_class=".urlencode($class)."'
class='class-card'>

<h3>$class</h3>

<p>".$countData['total']." Students</p>

</a>

";
}

?>

</div>

<?php endif; ?>

<?php

if($current_class):

?>

<h2>

📚 <?= htmlspecialchars($current_class) ?> Students

</h2>

<table>

<tr>

<th>#</th>
<th>Assessment No</th>
<th>Student Name</th>
<th>Gender</th>
<th>Stream</th>
<th>Parent Phone</th>
<th>Actions</th>

</tr>

<?php

$students =
mysqli_query($conn,

"SELECT *

FROM students

WHERE class='$current_class'

ORDER BY student_name ASC");

$count = 1;

while($row =
mysqli_fetch_assoc($students)){

?>

<tr>

<td><?= $count++ ?></td>

<td><?= $row['assessment_no'] ?></td>

<td><?= $row['student_name'] ?></td>

<td><?= $row['gender'] ?></td>

<td><?= $row['stream'] ?></td>

<td><?= $row['parent_phone'] ?></td>

<td>

<a href="add_new_entrant.php?edit=<?= $row['id'] ?>"
class="edit-btn">

✏ Edit

</a>

<a href="add_new_entrant.php?delete=<?= $row['id'] ?>"
class="delete-btn"

onclick="return confirm('Delete student?')">

❌ Delete

</a>

</td>

</tr>

<?php } ?>

</table>

<?php endif; ?>

<?php

if(isset($_GET['edit'])):

$edit_id =
intval($_GET['edit']);

$edit_data =
mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT *

FROM students

WHERE id='$edit_id'")
);

?>

<h2>

✏ Edit Student

</h2>

<form method="POST">

<input
type="hidden"
name="id"
value="<?= $edit_data['id'] ?>">

<label>

Assessment Number

</label>

<input
type="text"
name="assessment_no"
value="<?= $edit_data['assessment_no'] ?>">
<label>

Stream

</label>

<input
type="text"
name="stream"
value="<?= $edit_data['stream'] ?>">

<label>

Student Name

</label>

<input
type="text"
name="student_name"
value="<?= $edit_data['student_name'] ?>"
required>

<label>

Gender

</label>

<select name="gender">

<option value="Male"
<?= ($edit_data['gender']=='Male')?'selected':'' ?>>

Male

</option>

<option value="Female"
<?= ($edit_data['gender']=='Female')?'selected':'' ?>>

Female

</option>

</select>

<label>

Class

</label>

<select name="class">

<?php

$classes = [

'Play Group',
'PP1',
'PP2'

];

for($i=1;$i<=9;$i++){

$classes[] = "Grade $i";
}

foreach($classes as $c){

?>

<option value="<?= $c ?>"
<?= ($edit_data['class']==$c)?'selected':'' ?>>

<?= $c ?>

</option>

<?php } ?>

</select>

<label>

Parent Phone

</label>

<input
type="text"
name="parent_phone"
value="<?= $edit_data['parent_phone'] ?>"
required>

<input
type="submit"
name="edit_student"
value="Update Student">

</form>

<?php endif; ?>

</div>

</body>
</html>
```
