<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['admin_id'])) {

    echo "<script>
    alert('Unauthorized Access!');
    window.location.href='../login.php';
    </script>";

    exit();
}

$students_to_print = [];
$receipt_generated = false;

if(isset($_POST['generate_receipt'])){

    $mode = $_POST['mode'];

    /* ======================================
       PAID RECEIPTS
    ====================================== */

    if($mode == 'paid'){

        $receipt_option = $_POST['receipt_option'];

        /* TODAY RECEIPTS */

        if($receipt_option == 'today'){

            $today = date('Y-m-d');

            $query = mysqli_query($conn,

                "SELECT *

                FROM fee_transactions

                WHERE payment_date='$today'"
            );

            while($row = mysqli_fetch_assoc($query)){

                $students_to_print[] = $row;
            }
        }

        /* ONE STUDENT RECEIPT */

        else{

            $student_name = mysqli_real_escape_string(
                $conn,
                $_POST['student_name']
            );

            $query = mysqli_query($conn,

                "SELECT *

                FROM fee_transactions

                WHERE student_name='$student_name'

                ORDER BY id DESC

                LIMIT 1"
            );

            while($row = mysqli_fetch_assoc($query)){

                $students_to_print[] = $row;
            }
        }
    }

    /* ======================================
       BALANCE RECEIPTS
    ====================================== */

    else{

        $selected_class = $_POST['selected_class'];

        $minimum_balance = floatval($_POST['minimum_balance']);

        if($selected_class == 'All'){

            $query = mysqli_query($conn,

                "SELECT *

                FROM fees_records

                WHERE balance >= '$minimum_balance'"
            );

        } else {

            $query = mysqli_query($conn,

                "SELECT *

                FROM fees_records

                WHERE class='$selected_class'

                AND balance >= '$minimum_balance'"
            );
        }

        while($row = mysqli_fetch_assoc($query)){

            $students_to_print[] = $row;
        }
    }

    $receipt_generated = true;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Jamwa Star School Receipts</title>

<style>

body{
    font-family:Arial;
    background:#eef2f7;
    padding:20px;
}

.container{
    max-width:1200px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    padding:10px 20px;
    background:#800000;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:5px;
    font-weight:bold;
}

.back-btn{
    background:#0077b6;
    color:white;
    padding:10px 16px;
    text-decoration:none;
    border-radius:5px;
    display:inline-block;
    margin-bottom:15px;
    font-weight:bold;
}

.receipt-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
    margin-top:20px;
}

.receipt{
    border:3px solid #800000;
    border-radius:12px;
    padding:18px;
    min-height:350px;
    position:relative;
    page-break-inside:avoid;
    background:linear-gradient(to bottom,#ffffff,#f8f9fa);
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    overflow:hidden;
}

.receipt::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:12px;
    background:linear-gradient(to right,#800000,#ffb703,#0077b6);
}

.receipt h2{
    text-align:center;
    margin-top:15px;
    color:#800000;
    font-size:22px;
}

.receipt h3{
    text-align:center;
    color:#444;
    margin-bottom:10px;
}

.receipt p{
    margin:7px 0;
    font-size:13px;
    color:#222;
}

.notice{
    margin-top:18px;
    line-height:1.6;
    font-size:12px;
    background:#fff3cd;
    padding:10px;
    border-left:5px solid #ffb703;
    border-radius:5px;
}

.watermark{
    position:absolute;
    top:45%;
    left:10%;
    font-size:32px;
    color:rgba(128,0,0,0.05);
    transform:rotate(-30deg);
    font-weight:bold;
}

.logo-box{
    text-align:center;
    margin-bottom:10px;
}

.logo-box img{
    width:70px;
    height:70px;
}

.no-print{
    margin-bottom:20px;
}

@media print{

    .no-print{
        display:none;
    }

    body{
        background:white;
        padding:0;
    }

    .receipt-grid{
        grid-template-columns:1fr 1fr;
        gap:10px;
    }

    .receipt{
        min-height:350px;
        box-shadow:none;
    }
}

</style>

<script>

function toggleMode(){

    let mode = document.getElementById('mode').value;

    if(mode == 'paid'){

        document.getElementById('paid_section').style.display='block';
        document.getElementById('balance_section').style.display='none';

    } else {

        document.getElementById('paid_section').style.display='none';
        document.getElementById('balance_section').style.display='block';
    }
}

function togglePaidOption(){

    let option = document.getElementById('receipt_option').value;

    if(option == 'student'){

        document.getElementById('student_box').style.display='block';

    } else {

        document.getElementById('student_box').style.display='none';
    }
}

</script>

</head>
<body>

<div class="container">

<div class="no-print">

<a href="../dashboard.php" class="back-btn">
⬅ Back To Dashboard
</a>

<h2 style="text-align:center;">
🧾 Jamwa Star School Receipt Generator
</h2>

<form method="POST">

<label>Receipt Type</label>

<select name="mode"
        id="mode"
        onchange="toggleMode()"
        required>

<option value="">Select</option>

<option value="paid">
Paid Fee Receipts
</option>

<option value="balance">
Fee Balance Notices
</option>

</select>

<!-- PAID RECEIPTS -->

<div id="paid_section" style="display:none;">

<label>Receipt Option</label>

<select name="receipt_option"
        id="receipt_option"
        onchange="togglePaidOption()">

<option value="today">
All Receipts For Today
</option>

<option value="student">
One Student Receipt
</option>

</select>

<div id="student_box" style="display:none;">

<label>Student Name</label>

<input type="text"
       name="student_name"
       list="students">

<datalist id="students">

<?php

$students = mysqli_query($conn,

    "SELECT DISTINCT student_name

    FROM students

    ORDER BY student_name ASC"
);

while($student=mysqli_fetch_assoc($students)){

    echo "<option value='".$student['student_name']."'>";
}

?>

</datalist>

</div>

</div>

<!-- BALANCE RECEIPTS -->

<div id="balance_section" style="display:none;">

<label>Select Class</label>

<select name="selected_class">

<option value="All">
All School
</option>

<option value="Play Group">Play Group</option>
<option value="PP1">PP1</option>
<option value="PP2">PP2</option>

<?php

for($i=1; $i<=9; $i++){

    echo "<option value='Grade $i'>Grade $i</option>";
}

?>

</select>

<label>Minimum Balance</label>

<input type="number"
       name="minimum_balance"
       placeholder="e.g 2000">

</div>

<button type="submit"
        name="generate_receipt">

Generate Receipts

</button>

</form>

</div>

<?php if($receipt_generated && count($students_to_print) > 0){ ?>

<div class="receipt-grid">

<?php

foreach($students_to_print as $student){

?>

<div class="receipt">

<div class="watermark">
Jamwa Star School
</div>

<div class="logo-box">

<img src="../../uploads/logo.png">

</div>

<h2>JAMWA STAR SCHOOL</h2>

<h3>OFFICIAL RECEIPT</h3>

<hr>

<p>
<b>Student Name:</b>
<?= htmlspecialchars($student['student_name']) ?>
</p>

<p>
<b>Class:</b>
<?= htmlspecialchars($student['class']) ?>
</p>

<p>
<b>Date:</b>
<?= htmlspecialchars($student['payment_date']) ?>
</p>

<?php if($_POST['mode'] == 'paid'){ ?>

<p>
<b>Amount Paid:</b>
KES <?= number_format($student['amount_paid']) ?>
</p>

<p>
<b>Balance After Payment:</b>
KES <?= number_format($student['balance_after_payment']) ?>
</p>

<p class="notice">

Dear Parent/Guardian,<br><br>

Thank you for your fee payment and continued support to Jamwa Star School.

</p>

<?php } else { ?>

<p>
<b>Total Fee:</b>
KES <?= number_format($student['total_fee']) ?>
</p>

<p>
<b>Total Paid:</b>
KES <?= number_format($student['amount_paid']) ?>
</p>

<p>
<b>Current Balance:</b>
KES <?= number_format($student['balance']) ?>
</p>

<p class="notice">

Dear Parent/Guardian,<br><br>

Kindly clear the above fee balance to support smooth learning activities for the student.

</p>

<?php } ?>

</div>

<?php } ?>

</div>

<div class="no-print">

<br>

<button onclick="window.print()">
🖨 Print Receipts
</button>

</div>

<?php } ?>

</div>

</body>
</html>