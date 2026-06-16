<?php
session_start();

include('../db_connect.php');

/*
|--------------------------------------------------------------------------
TEACHER LOGIN CHECK
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['teacher_id'])) {

    header('Location: login_signup.php');
    exit();
}

/*
|--------------------------------------------------------------------------
GET TEACHER DETAILS
|--------------------------------------------------------------------------
*/

$teacher_id = $_SESSION['teacher_id'];

$teacher = mysqli_fetch_assoc(

    mysqli_query(
        $conn,
        "SELECT * FROM teachers WHERE id='$teacher_id'"
    )
);

$teacher_name =
$teacher['teacher_name'] ?? 'Teacher';

$teacher_subject =
$teacher['subject'] ?? 'Not Assigned';

$teacher_classes =
$teacher['classes'] ?? 'No Classes Assigned';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Teacher Dashboard | Yian Star School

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

    min-height:100vh;
}

/*
|--------------------------------------------------------------------------
TOPBAR
|--------------------------------------------------------------------------
*/

.top-bar{

    background:white;

    padding:20px 30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.top-left h2{

    color:#333;
}

.top-left p{

    color:#777;

    margin-top:5px;
}

.logout-btn{

    background:#e74c3c;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:10px;

    cursor:pointer;

    font-weight:600;

    text-decoration:none;
}

/*
|--------------------------------------------------------------------------
MAIN
|--------------------------------------------------------------------------
*/

.main{

    padding:25px;
}

/*
|--------------------------------------------------------------------------
TEACHER INFO
|--------------------------------------------------------------------------
*/

.teacher-info{

    background:white;

    padding:25px;

    border-radius:20px;

    margin-bottom:25px;

    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.teacher-info h3{

    color:#800000;

    margin-bottom:15px;
}

.teacher-info p{

    margin-bottom:10px;

    color:#444;
}

/*
|--------------------------------------------------------------------------
CARDS
|--------------------------------------------------------------------------
*/

.dashboard{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(260px,1fr));

    gap:22px;
}

.card{

    color:white;

    text-decoration:none;

    padding:30px;

    border-radius:22px;

    transition:0.3s;

    box-shadow:0 8px 20px rgba(0,0,0,0.12);

    position:relative;

    overflow:hidden;
}

.card::before{

    content:'';

    position:absolute;

    top:-50px;
    right:-50px;

    width:140px;
    height:140px;

    background:rgba(255,255,255,0.1);

    border-radius:50%;
}

.card:hover{

    transform:translateY(-6px);
}

.card h3{

    font-size:22px;

    margin-bottom:12px;
}

.card p{

    font-size:14px;

    opacity:0.95;

    line-height:1.6;
}

/*
|--------------------------------------------------------------------------
COLORS
|--------------------------------------------------------------------------
*/

.green{
    background:linear-gradient(135deg,#11998e,#38ef7d);
}

.blue{
    background:linear-gradient(135deg,#36d1dc,#5b86e5);
}

.orange{
    background:linear-gradient(135deg,#f7971e,#ffd200);
}

.red{
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
}

.purple{
    background:linear-gradient(135deg,#8e2de2,#4a00e0);
}

.teal{
    background:linear-gradient(135deg,#136a8a,#267871);
}

.maroon{
    background:linear-gradient(135deg,#800000,#c0392b);
}

/*
|--------------------------------------------------------------------------
FOOTER
|--------------------------------------------------------------------------
*/

.footer{

    text-align:center;

    margin-top:40px;

    color:#777;

    font-size:14px;
}

/*
|--------------------------------------------------------------------------
RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .dashboard{

        grid-template-columns:1fr;
    }

    .top-bar{

        flex-direction:column;

        align-items:flex-start;

        gap:15px;
    }
}

</style>

</head>

<body>

<!-- TOP BAR -->

<div class="top-bar">

<div class="top-left">

<h2>

Welcome,
<?= htmlspecialchars($teacher_name) ?>

👋

</h2>

<p>

<?= date('l, F jS Y') ?>

</p>

</div>

<a href="logout.php"
class="logout-btn">

🚪 Logout

</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TEACHER INFO -->

<div class="teacher-info">

<h3>

👨‍🏫 Teacher Information

</h3>

<p>

<strong>Subject:</strong>

<?= htmlspecialchars($teacher_subject) ?>

</p>

<p>

<strong>Assigned Classes:</strong>

<?= htmlspecialchars($teacher_classes) ?>

</p>

<p>

Teachers can only manage the classes assigned to them.

</p>

</div>

<!-- DASHBOARD -->

<div class="dashboard">

<!-- ADD STUDENTS -->

<a href="section/add_student.php"
class="card green">

<h3>

➕ Add Students

</h3>

<p>

Register new entrants and manage students in your assigned classes.

</p>

</a>

<!-- UPLOAD RESULTS -->

<a href="section/upload_results.php"
class="card purple">

<h3>

📘 Upload Results

</h3>

<p>

Upload examination results for your assigned classes only.

</p>

</a>

<!-- VIEW RESULTS -->

<a href="section/view_results.php"
class="card blue">

<h3>

📊 View Results

</h3>

<p>

View uploaded CBC results and rankings.

</p>

</a>

<!-- REPORT CARDS -->

<a href="section/view_class_report_cards.php"
class="card orange">

<h3>

📗 Report Cards

</h3>

<p>

Generate beautiful CBC report cards for the whole class.

</p>

</a>

<!-- ATTENDANCE -->

<a href="section/attendance.php"
class="card teal">

<h3>

🕒 Attendance

</h3>

<p>

Mark and manage student attendance.

</p>

</a>

<!-- HEALTH -->

<a href="section/health_check.php"
class="card red">

<h3>

🏥 Health Check

</h3>

<p>

Update student health monitoring records.

</p>

</a>

<!-- TEXTBOOKS -->

<a href="section/textbooks.php"
class="card blue">

<h3>

📚 Textbooks

</h3>

<p>

Access textbooks and learning resources.

</p>

</a>

<!-- INVENTORY -->

<a href="section/inventory.php"
class="card maroon">

<h3>

📦 Inventory

</h3>

<p>

Manage school inventory and resources.

</p>

</a>

<!-- PAYMENTS -->

<a href="section/payements.php"
class="card green">

<h3>

💳 Payments

</h3>

<p>

View fee payment records and balances.

</p>

</a>

<!-- CALENDAR -->

<a href="section/events_calendar.php"
class="card purple">

<h3>

📅 School Calendar

</h3>

<p>

View school schedules and upcoming events.

</p>

</a>

<!-- PROFILE -->

<a href="section/profile.php"
class="card orange">

<h3>

👤 My Profile

</h3>

<p>

Update your teacher profile and settings.

</p>

</a>

</div>

<!-- FOOTER -->

<div class="footer">

Designed & Compiled By

<strong>

Tr. Brian Lemayian

</strong>

• 2025

</div>

</div>

</body>
</html>
```
