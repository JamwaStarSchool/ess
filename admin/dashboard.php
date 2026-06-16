<?php
session_start();
include('../db_connect.php');

/*
|--------------------------------------------------------------------------
SECURITY
|--------------------------------------------------------------------------
*/

if(!isset($_SESSION['admin_id'])){

    header("Location: login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
HELPER FUNCTION
|--------------------------------------------------------------------------
*/

function getCount($conn, $query){

    $result = mysqli_query($conn, $query);

    if($result){

        $row = mysqli_fetch_assoc($result);

        return $row['count'] ?? 0;
    }

    return 0;
}

/*
|--------------------------------------------------------------------------
COUNTS
|--------------------------------------------------------------------------
*/

$new_messages = getCount($conn,
"SELECT COUNT(*) as count FROM parent_messages WHERE status='Unread'");

$teachers_count = getCount($conn,
"SELECT COUNT(*) as count FROM teachers");

/*
|--------------------------------------------------------------------------
ADMIN DETAILS
|--------------------------------------------------------------------------
*/

$current_time = date('H:i A');

$admin_name =
$_SESSION['admin_username'] ?? 'Administrator';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Yian Star School Dashboard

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

    display:flex;

    min-height:100vh;
}

/*
|--------------------------------------------------------------------------
SIDEBAR
|--------------------------------------------------------------------------
*/

.sidebar{

    width:260px;

    background:
    linear-gradient(180deg,#800000,#3d0000);

    color:white;

    min-height:100vh;

    position:fixed;

    padding:20px 15px;

    box-shadow:5px 0 15px rgba(0,0,0,0.15);
}

.logo{

    text-align:center;

    margin-bottom:40px;
}

.logo h1{

    font-size:28px;

    margin-bottom:5px;
}

.logo p{

    font-size:13px;

    opacity:0.8;
}

.sidebar a{

    display:block;

    padding:15px 18px;

    color:white;

    text-decoration:none;

    border-radius:12px;

    margin-bottom:12px;

    transition:0.3s;

    font-size:15px;

    font-weight:500;
}

.sidebar a:hover{

    background:rgba(255,255,255,0.15);

    transform:translateX(5px);
}

/*
|--------------------------------------------------------------------------
MAIN
|--------------------------------------------------------------------------
*/

.main{

    margin-left:260px;

    width:100%;

    padding:25px;
}

/*
|--------------------------------------------------------------------------
TOP BAR
|--------------------------------------------------------------------------
*/

.top-bar{

    background:white;

    padding:22px;

    border-radius:20px;

    box-shadow:0 5px 15px rgba(0,0,0,0.08);

    margin-bottom:30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;
}

.top-bar h2{

    color:#333;
}

.top-bar p{

    color:#777;

    margin-top:5px;
}

.logout-btn{

    background:#e74c3c;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:12px;

    cursor:pointer;

    font-weight:600;

    transition:0.3s;
}

.logout-btn:hover{

    background:#c0392b;
}

/*
|--------------------------------------------------------------------------
DASHBOARD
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

    font-size:24px;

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

/*
|--------------------------------------------------------------------------
RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    body{
        flex-direction:column;
    }

    .sidebar{

        width:100%;

        position:relative;

        min-height:auto;
    }

    .main{

        margin-left:0;
    }

    .dashboard{

        grid-template-columns:1fr;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">

<h1>YS ADMIN</h1>

<p>

Yian Star School System

</p>

</div>

<a href="dashboard.php">

🏠 Dashboard

</a>

<a href="../admin/sections/messages.php">

💬 Messages

</a>

<a href="../admin/sections/admin_view_results.php">

📘 Results

</a>

<a href="../admin/sections/attendance.php">

🕒 Attendance

</a>

<a href="../admin/sections/calendar.php">

📅 Calendar

</a>

<a href="../admin/sections/approve_teachers.php">

👨‍🏫 Teachers

</a>

<a href="logout.php">

🚪 Logout

</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOP BAR -->

<div class="top-bar">

<div>

<h2>

Welcome,
<?= htmlspecialchars($admin_name) ?>

</h2>

<p>

<?= date('l, F jS Y') ?>

|

<?= $current_time ?>

</p>

</div>

<form action="logout.php" method="POST">

<button
type="submit"
class="logout-btn">

Logout

</button>

</form>

</div>

<!-- DASHBOARD -->

<div class="dashboard">

<!-- FEES -->

<a href="../admin/sections/fee_management.php"
class="card green">

<h3>

💰 Fee Management

</h3>

<p>

Manage fee payments, balances and student financial records.

</p>

</a>

<!-- MESSAGES -->

<a href="../admin/sections/messages.php"
class="card blue">

<h3>

📩 Bulk SMS

</h3>

<p>

<?= $new_messages ?> New Messages

</p>

</a>

<!-- RESULTS -->

<a href="../admin/sections/admin_view_results.php"
class="card purple">

<h3>

📘 Results

</h3>

<p>

Manage and publish examination results.

</p>

</a>

<!-- REPORT CARDS -->

<a href="../admin/sections/admin_view_report_cards.php"
class="card orange">

<h3>

📗 Report Cards

</h3>

<p>

Generate and print report cards.

</p>

</a>

<!-- NEW ENTRANT -->

<a href="../admin/sections/add_new_entrant.php"
class="card teal">

<h3>

🧑‍🎓 New Entrant

</h3>

<p>

Register newly admitted students.

</p>

</a>

<!-- TEACHERS -->

<a href="../admin/sections/approve_teachers.php"
class="card red">

<h3>

👨‍🏫 Teachers

</h3>

<p>

<?= $teachers_count ?> Teachers Registered

</p>

</a>

<!-- EXPENSES -->

<a href="../admin/sections/expenses.php"
class="card orange">

<h3>

📊 Expenses

</h3>

<p>

Track school operational expenses.

</p>

</a>

<!-- FINANCIAL -->

<a href="../admin/sections/financial_statement.php?page=statement"
class="card green">

<h3>

📈 Financial Statement

</h3>

<p>

Monitor school financial performance.

</p>

</a>

<!-- ATTENDANCE -->

<a href="../admin/sections/attendance.php"
class="card blue">

<h3>

🕒 Attendance

</h3>

<p>

Track attendance records and reports.

</p>

</a>

<!-- CALENDAR -->

<a href="../admin/sections/calendar.php"
class="card purple">

<h3>

📅 School Calendar

</h3>

<p>

Manage school schedules and events.

</p>

</a>

<!-- DIARY -->

<a href="../admin/sections/diary.php"
class="card red">

<h3>

📔 School Diary

</h3>

<p>

Manage school daily activities and notes.

</p>

</a>

<!-- INVENTORY -->

<a href="../admin/sections/inventory.php"
class="card teal">

<h3>

🏫 Inventory

</h3>

<p>

Track school assets and supplies.

</p>

</a>

</div>

</div>

</body>
</html>