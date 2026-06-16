<?php
session_start();
include('../../db_connect.php');

/*
|--------------------------------------------------------------------------
LOGIN CHECK
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['teacher_id'])) {

    header('Location: ../login_signup.php');
    exit();
}

/*
|--------------------------------------------------------------------------
GET TEACHER DETAILS
|--------------------------------------------------------------------------
*/

$teacher_id = $_SESSION['teacher_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM teachers WHERE id='$teacher_id'"
);

$teacher = mysqli_fetch_assoc($query);

/*
|--------------------------------------------------------------------------
SAVE PROFILE
|--------------------------------------------------------------------------
*/

if (isset($_POST['save_profile'])) {

    $name =
    mysqli_real_escape_string(
    $conn,
    $_POST['name'] ?? ''
    );

    $phone =
    mysqli_real_escape_string(
    $conn,
    $_POST['phone'] ?? ''
    );

    $email =
    mysqli_real_escape_string(
    $conn,
    $_POST['email'] ?? ''
    );

    $role =
    mysqli_real_escape_string(
    $conn,
    $_POST['role'] ?? ''
    );

    $classes =
    isset($_POST['classes'])
    ? implode(", ", $_POST['classes'])
    : '';

    $subjects =
    isset($_POST['subjects'])
    ? implode(", ", $_POST['subjects'])
    : '';

    $department =
    mysqli_real_escape_string(
    $conn,
    $_POST['department'] ?? ''
    );

    $class_incharge =
    mysqli_real_escape_string(
    $conn,
    $_POST['class_incharge'] ?? ''
    );

    mysqli_query($conn,

    "UPDATE teachers SET

    name='$name',
    phone='$phone',
    email='$email',
    role='$role',
    classes='$classes',
    subject='$subjects',
    department_incharge='$department',
    class_incharge='$class_incharge',
    approval_status='Pending'

    WHERE id='$teacher_id'");

    $success =
    "✅ Profile updated successfully!";

    // REFRESH DATA

    $query = mysqli_query(
        $conn,
        "SELECT * FROM teachers WHERE id='$teacher_id'"
    );

    $teacher = mysqli_fetch_assoc($query);
}

/*
|--------------------------------------------------------------------------
PRESELECT
|--------------------------------------------------------------------------
*/

$selected_classes =
array_map(
    'trim',
    explode(",", $teacher['classes'] ?? '')
);

$selected_subjects =
array_map(
    'trim',
    explode(",", $teacher['subject'] ?? '')
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Teacher Profile | Yian Star School

</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Poppins',sans-serif;

    background:#eef2f7;

    padding:25px;
}

.container{

    max-width:1000px;

    margin:auto;
}

.card{

    background:white;

    border-radius:25px;

    padding:35px;

    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;

    flex-wrap:wrap;
}

.top h1{

    color:#800000;
}

.back-btn{

    text-decoration:none;

    background:#800000;

    color:white;

    padding:12px 20px;

    border-radius:10px;

    font-weight:600;
}

.success{

    background:#d4edda;

    color:#155724;

    padding:15px;

    border-left:5px solid green;

    border-radius:10px;

    margin-bottom:20px;
}

.info-box{

    background:#f8f9fa;

    padding:20px;

    border-radius:15px;

    margin-bottom:25px;
}

.info-box p{

    margin-bottom:10px;

    color:#555;
}

label{

    display:block;

    margin-bottom:8px;

    margin-top:18px;

    font-weight:600;

    color:#444;
}

input,
select{

    width:100%;

    padding:14px;

    border-radius:12px;

    border:1px solid #ccc;

    font-size:15px;
}

button{

    width:100%;

    padding:15px;

    background:
    linear-gradient(135deg,#800000,#b22222);

    color:white;

    border:none;

    border-radius:12px;

    font-size:16px;

    font-weight:600;

    margin-top:25px;

    cursor:pointer;

    transition:0.3s;
}

button:hover{

    transform:translateY(-3px);
}

/*
|--------------------------------------------------------------------------
CHECKBOX GRID
|--------------------------------------------------------------------------
*/

.checkbox-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(180px,1fr));

    gap:15px;

    margin-top:15px;
}

.check-card{

    background:#f8f9fa;

    padding:15px;

    border-radius:12px;

    border:1px solid #ddd;

    cursor:pointer;

    transition:0.3s;

    display:flex;

    align-items:center;

    gap:10px;

    font-size:14px;

    font-weight:500;
}

.check-card:hover{

    background:#f1f1f1;

    transform:translateY(-2px);
}

.check-card input{

    width:auto;
}

@media(max-width:768px){

    .top{

        flex-direction:column;

        gap:15px;

        align-items:flex-start;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="top">

<h1>

👤 Teacher Profile

</h1>

<a href="../dashboard.php"
class="back-btn">

⬅ Back To Dashboard

</a>

</div>

<?php if(isset($success)){ ?>

<div class="success">

<?= $success ?>

</div>

<?php } ?>

<div class="info-box">

<p>

<strong>Name:</strong>

<?= htmlspecialchars($teacher['name'] ?? 'N/A') ?>

</p>

<p>

<strong>Classes:</strong>

<?= htmlspecialchars($teacher['classes'] ?? 'Not Assigned') ?>

</p>

<p>

<strong>Subjects:</strong>

<?= htmlspecialchars($teacher['subject'] ?? 'Not Assigned') ?>

</p>

</div>

<form method="POST">

<label>

Full Name

</label>

<input
type="text"
name="name"
value="<?= htmlspecialchars($teacher['name'] ?? '') ?>"
required>

<label>

Phone Number

</label>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($teacher['phone'] ?? '') ?>"
required>

<label>

Email Address

</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($teacher['email'] ?? '') ?>"
required>

<label>

Teacher Role

</label>

<select name="role" required>

<option value="">

-- Select Role --

</option>

<option value="Class Teacher">

Class Teacher

</option>

<option value="Subject Teacher">

Subject Teacher

</option>

<option value="Senior Teacher">

Senior Teacher

</option>

</select>

<label>

Classes You Teach

</label>

<div class="checkbox-grid">

<?php

for($i=1;$i<=9;$i++){

    $class = "Grade $i";

    $checked =
    in_array($class,$selected_classes)
    ? 'checked'
    : '';

?>

<label class="check-card">

<input
type="checkbox"
name="classes[]"
value="<?= $class ?>"
<?= $checked ?>>

<span>

<?= $class ?>

</span>

</label>

<?php } ?>

</div>

<label>

Subjects You Teach

</label>

<div class="checkbox-grid">

<?php

$subjects = [

'Mathematics',
'English',
'Kiswahili',
'Science',
'Social Studies',
'CRE',
'Agriculture',
'Nutrition',
'Computer Studies'

];

foreach($subjects as $subj){

    $checked =
    in_array($subj,$selected_subjects)
    ? 'checked'
    : '';

?>

<label class="check-card">

<input
type="checkbox"
name="subjects[]"
value="<?= $subj ?>"
<?= $checked ?>>

<span>

<?= $subj ?>

</span>

</label>

<?php } ?>

</div>

<label>

Department In Charge

</label>

<input
type="text"
name="department"
value="<?= htmlspecialchars($teacher['department_incharge'] ?? '') ?>">

<label>

Class In Charge

</label>

<input
type="text"
name="class_incharge"
value="<?= htmlspecialchars($teacher['class_incharge'] ?? '') ?>">

<button
type="submit"
name="save_profile">

💾 Save Profile

</button>

</form>

</div>

</div>

</body>
</html>