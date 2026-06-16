<?php

session_start();
include('../../db_connect.php');

$page = $_GET['page'] ?? '';

if (!isset($_SESSION['admin_id'])) {

    echo "<script>
    alert('Unauthorized Access!');
    window.location.href='../login.php';
    </script>";

    exit();
}

/* SAVE PAYMENT */

if(isset($_POST['save_payment'])){

    $student_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['student_name'])
    );

    $class = mysqli_real_escape_string(
        $conn,
        $_POST['class']
    );

    $payment_type = mysqli_real_escape_string(
        $conn,
        $_POST['payment_type']
    );

    $term = mysqli_real_escape_string(
        $conn,
        $_POST['term']
    );

    $year = intval($_POST['year']);

    $amount_paid_now = floatval(
        $_POST['amount_paid']
    );

    $payment_date = $_POST['payment_date'];

    /* OFFICIAL AMOUNTS */

    $official_amount = 0;

    if($payment_type == 'School Fees'){

        if(
            $class == 'Play Group' ||
            $class == 'PP1' ||
            $class == 'PP2'
        ){

            if($term == 'Term 1') $official_amount = 8000;
            else if($term == 'Term 2') $official_amount = 6000;
            else $official_amount = 4000;
        }

        else if(
            $class == 'Grade 1' ||
            $class == 'Grade 2' ||
            $class == 'Grade 3'
        ){

            if($term == 'Term 1') $official_amount = 8000;
            else $official_amount = 6000;
        }

        else if(
            $class == 'Grade 4' ||
            $class == 'Grade 5' ||
            $class == 'Grade 6'
        ){

            if($term == 'Term 1') $official_amount = 10000;
            else if($term == 'Term 2') $official_amount = 8000;
            else $official_amount = 6000;
        }

        else{

            if($term == 'Term 1') $official_amount = 12000;
            else if($term == 'Term 2') $official_amount = 10000;
            else $official_amount = 8000;
        }
    }

    else if($payment_type == 'Transport'){

        $official_amount = 3000;
    }

    else if($payment_type == 'Lunch'){

        $official_amount = 2500;
    }

    else if($payment_type == 'Remedials'){

        $official_amount = 2000;
    }

    else if($payment_type == 'Uniforms'){

        $official_amount = 5000;
    }

    else if($payment_type == 'Textbooks'){

        $official_amount = 3500;
    }

    /* CHECK EXISTING */

    $check = mysqli_query($conn,

        "SELECT *

        FROM student_payments

        WHERE student_name='$student_name'

        AND class='$class'

        AND payment_type='$payment_type'

        AND term='$term'

        AND year='$year'

        LIMIT 1"
    );

    if(mysqli_num_rows($check) > 0){

        $old = mysqli_fetch_assoc($check);

        $previous_paid = $old['total_paid'];

        $new_total_paid =
        $previous_paid + $amount_paid_now;

        $new_balance =
        $official_amount - $new_total_paid;

        mysqli_query($conn,

            "UPDATE student_payments SET

            total_paid='$new_total_paid',
            balance='$new_balance',
            payment_date='$payment_date'

            WHERE id='".$old['id']."'"
        );

        mysqli_query($conn,

            "INSERT INTO payment_transactions
            (
                payment_id,
                student_name,
                class,
                payment_type,
                amount_paid,
                balance_after_payment,
                payment_date
            )

            VALUES
            (
                '".$old['id']."',
                '$student_name',
                '$class',
                '$payment_type',
                '$amount_paid_now',
                '$new_balance',
                '$payment_date'
            )"
        );

        $success =
        "✅ Payment updated successfully.";

    } else {

        $balance =
        $official_amount - $amount_paid_now;

        mysqli_query($conn,

            "INSERT INTO student_payments
            (
                student_name,
                class,
                payment_type,
                official_amount,
                total_paid,
                balance,
                term,
                year,
                payment_date
            )

            VALUES
            (
                '$student_name',
                '$class',
                '$payment_type',
                '$official_amount',
                '$amount_paid_now',
                '$balance',
                '$term',
                '$year',
                '$payment_date'
            )"
        );

        $payment_id = mysqli_insert_id($conn);

        mysqli_query($conn,

            "INSERT INTO payment_transactions
            (
                payment_id,
                student_name,
                class,
                payment_type,
                amount_paid,
                balance_after_payment,
                payment_date
            )

            VALUES
            (
                '$payment_id',
                '$student_name',
                '$class',
                '$payment_type',
                '$amount_paid_now',
                '$balance',
                '$payment_date'
            )"
        );

        $success =
        "✅ First payment saved successfully.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Jamwa Star School Fee Management</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1500px;
    margin:auto;
}

.card-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.menu-card{
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    text-decoration:none;
    color:black;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    border-top:5px solid #800000;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    margin-top:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

input,
select{
    width:100%;
    padding:10px;
    margin-bottom:8px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}

button{
    background:#800000;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
    margin-top:10px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    font-size:13px;
}

th, td{
    border:1px solid #ccc;
    padding:7px;
    text-align:center;
}

th{
    background:#5a189a;
    color:white;
}

.back-btn{
    background:#0077b6;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
    display:inline-block;
    margin-bottom:15px;
}

.success{
    background:#d4edda;
    padding:12px;
    margin-bottom:15px;
    border-left:5px solid green;
}

.summary-box{
    background:#f8f9fa;
    padding:15px;
    border-radius:8px;
    margin-bottom:15px;
}

.green{
    color:green;
    font-weight:bold;
}

.red{
    color:red;
    font-weight:bold;
}

.section-buttons{
    margin-top:20px;
}

</style>

</head>
<body>

<div class="container">

<a href="../dashboard.php"
   class="back-btn">

⬅ Dashboard

</a>

<h2 style="text-align:center;color:#800000;">

💰 Jamwa Star School Fee Management

</h2>

<?php
if(isset($success)){
echo "<div class='success'>$success</div>";
}
?>

<!-- MAIN CARDS -->

<?php if($page == ''){ ?>

<div class="card-grid">

<a href="?page=add_payment"
   class="menu-card">

<h2>➕ Add Payment</h2>
<p>Record student payments</p>

</a>

<a href="?page=fee_records"
   class="menu-card">

<h2>📚 Fee Records</h2>
<p>View all payment records</p>

</a>

<a href="?page=statements"
   class="menu-card">

<h2>📄 Statements</h2>
<p>Generate student statements</p>

</a>

</div>

<?php } ?>

<!-- ADD PAYMENT -->

<?php if($page == 'add_payment'){ ?>

<div class="card">

<a href="fee_management.php"
   class="back-btn">

⬅ Back

</a>

<h3>➕ Add Student Payment</h3>

<form method="POST">

<div class="form-grid">

<div>

<label>Student Name</label>

<input type="text"
       name="student_name"
       list="students"
       required>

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

<div>

<label>Class</label>

<select name="class"
        id="class"
        onchange="calculateOfficialAmount()"
        required>

<option value="">Select</option>

<option value="Play Group">Play Group</option>
<option value="PP1">PP1</option>
<option value="PP2">PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option value='Grade $i'>Grade $i</option>";
}

?>

</select>

</div>

<div>

<label>Payment Type</label>

<select name="payment_type"
        id="payment_type"
        onchange="calculateOfficialAmount()">

<option value="School Fees">
School Fees
</option>

<option value="Transport">
Transport
</option>

<option value="Lunch">
Lunch
</option>

<option value="Remedials">
Remedials
</option>

<option value="Uniforms">
Uniforms
</option>

<option value="Textbooks">
Textbooks
</option>

</select>

</div>

<div>

<label>Term</label>

<select name="term"
        id="term"
        onchange="calculateOfficialAmount()">

<option value="Term 1">Term 1</option>
<option value="Term 2">Term 2</option>
<option value="Term 3">Term 3</option>

</select>

</div>

<div>

<label>Official Amount</label>

<input type="number"
       id="official_amount"
       readonly>

</div>

<div>

<label>Amount Paying</label>

<input type="number"
       name="amount_paid"
       id="amount_paid"
       onkeyup="calculateBalance()"
       required>

</div>

<div>

<label>Balance</label>

<input type="number"
       id="balance"
       readonly>

</div>

<div>

<label>Date Paid</label>

<input type="date"
       name="payment_date"
       value="<?= date('Y-m-d') ?>">

</div>

<div>

<label>Year</label>

<input type="number"
       name="year"
       value="<?= date('Y') ?>">

</div>

</div>

<button type="submit"
        name="save_payment">

💾 Save Payment

</button>

</form>

</div>

<?php } ?>

<!-- FEE RECORDS -->

<?php if($page == 'fee_records'){ ?>

<div class="card">

<a href="fee_management.php"
   class="back-btn">

⬅ Back

</a>

<h3>📚 Fee Records</h3>

<form method="GET">

<input type="hidden"
       name="page"
       value="fee_records">

<div class="form-grid">

<div>

<label>Payment Type</label>

<select name="payment_type" required>

<option value="">Select</option>

<option value="School Fees">
School Fees
</option>

<option value="Transport">
Transport
</option>

<option value="Lunch">
Lunch
</option>

<option value="Remedials">
Remedials
</option>

<option value="Uniforms">
Uniforms
</option>

<option value="Textbooks">
Textbooks
</option>

</select>

</div>

<div>

<label>Select Class</label>

<select name="filter_class" required>

<option value="">Select</option>

<option value="Play Group">
Play Group
</option>

<option value="PP1">PP1</option>
<option value="PP2">PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option value='Grade $i'>
Grade $i
</option>";
}

?>

</select>

</div>

</div>

<button type="submit">

Load Records

</button>

</form>

<?php

if(isset($_GET['payment_type'])){

$type = mysqli_real_escape_string(
$conn,
$_GET['payment_type']
);

$class = mysqli_real_escape_string(
$conn,
$_GET['filter_class']
);

$q = mysqli_query($conn,

"SELECT *

FROM student_payments

WHERE payment_type='$type'

AND class='$class'

ORDER BY student_name ASC"
);

$totals = mysqli_query($conn,

"SELECT

SUM(total_paid) AS paid,

SUM(balance) AS balances

FROM student_payments

WHERE payment_type='$type'

AND class='$class'"
);

$t = mysqli_fetch_assoc($totals);

?>

<hr>

<h3>

<?= $type ?> Records -
<?= $class ?>

</h3>

<div class="summary-box">

<strong>

💰 Total Paid By Class

</strong>

<div class="green">

Ksh <?= number_format($t['paid'],2) ?>

</div>

</div>

<div class="summary-box">

<strong>

📌 Total Balance Owed

</strong>

<div class="red">

Ksh <?= number_format($t['balances'],2) ?>

</div>

</div>

<table>

<tr>

<th>Student</th>
<th>Class</th>
<th>Term</th>
<th>Official Amount</th>
<th>Total Paid</th>
<th>Balance</th>
<th>Date</th>

</tr>

<?php

while($r=mysqli_fetch_assoc($q)){

echo "

<tr>

<td>{$r['student_name']}</td>

<td>{$r['class']}</td>

<td>{$r['term']}</td>

<td>{$r['official_amount']}</td>

<td>{$r['total_paid']}</td>

<td>{$r['balance']}</td>

<td>{$r['payment_date']}</td>

</tr>

";
}

?>

</table>

<?php } ?>

</div>

<?php } ?>

<!-- STATEMENTS -->

<?php if($page == 'statements'){ ?>

<div class="card">

<a href="fee_management.php"
   class="back-btn">

⬅ Back

</a>

<h2 style="text-align:center;color:#800000;">

📄 Student Financial Statement

</h2>

<form method="GET">

<input type="hidden"
       name="page"
       value="statements">

<div class="form-grid">

<div>

<label>Student Name</label>

<input type="text"
       name="student_name"
       list="students"
       required>

</div>

<div>

<label>Select Class</label>

<select name="student_class" required>

<option value="">Select Class</option>

<option value="Play Group">
Play Group
</option>

<option value="PP1">PP1</option>
<option value="PP2">PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option value='Grade $i'>
Grade $i
</option>";
}

?>

</select>

</div>

</div>

<button type="submit">

Generate Statement

</button>

</form>

<?php

if(isset($_GET['student_name'])){

$name = mysqli_real_escape_string(
$conn,
$_GET['student_name']
);

$class = mysqli_real_escape_string(
$conn,
$_GET['student_class']
);

$records = mysqli_query($conn,

"SELECT *

FROM student_payments

WHERE student_name='$name'

AND class='$class'

ORDER BY payment_type ASC"
);

$transactions = mysqli_query($conn,

"SELECT *

FROM payment_transactions

WHERE student_name='$name'

AND class='$class'

ORDER BY payment_date ASC"
);

?>

<hr>

<div id="printStatement">

<div style='text-align:center;'>

<h1 style='margin-bottom:0;color:#800000;'>

JAMWA STAR SCHOOL

</h1>

<p style='margin-top:5px;'>

OFFICIAL STUDENT FINANCIAL STATEMENT

</p>

</div>

<hr>

<table style="margin-bottom:20px;">

<tr>

<td>

<strong>Student Name:</strong>

<?= htmlspecialchars($name) ?>

</td>

<td>

<strong>Class:</strong>

<?= htmlspecialchars($class) ?>

</td>

<td>

<strong>Date:</strong>

<?= date('d M Y') ?>

</td>

</tr>

</table>

<h3 style="color:#800000;">

📚 Payment Summary

</h3>

<table>

<tr>

<th>Payment Type</th>
<th>Official Amount</th>
<th>Total Paid</th>
<th>Balance</th>
<th>Term</th>
<th>Year</th>

</tr>

<?php

$total_paid = 0;
$total_balance = 0;

while($r=mysqli_fetch_assoc($records)){

$total_paid += $r['total_paid'];

$total_balance += $r['balance'];

echo "

<tr>

<td>{$r['payment_type']}</td>

<td>Ksh ".number_format($r['official_amount'],2)."</td>

<td>Ksh ".number_format($r['total_paid'],2)."</td>

<td>Ksh ".number_format($r['balance'],2)."</td>

<td>{$r['term']}</td>

<td>{$r['year']}</td>

</tr>

";
}

?>

<tr>

<td colspan='2'>

<strong>Total Paid</strong>

</td>

<td>

<strong>

Ksh <?= number_format($total_paid,2) ?>

</strong>

</td>

<td>

<strong>

Ksh <?= number_format($total_balance,2) ?>

</strong>

</td>

<td colspan='2'></td>

</tr>

</table>

<br>

<h3 style="color:#800000;">

💳 Payment Transactions History

</h3>

<table>

<tr>

<th>Date</th>
<th>Payment Type</th>
<th>Amount Paid</th>
<th>Balance After Payment</th>

</tr>

<?php

while($t=mysqli_fetch_assoc($transactions)){

echo "

<tr>

<td>{$t['payment_date']}</td>

<td>{$t['payment_type']}</td>

<td>Ksh ".number_format($t['amount_paid'],2)."</td>

<td>Ksh ".number_format($t['balance_after_payment'],2)."</td>

</tr>

";
}

?>

</table>

<br>

<div style='
background:#f8f9fa;
padding:15px;
border-left:5px solid #800000;
line-height:1.8;
'>

<strong>Notice To Parent/Guardian</strong>

<br><br>

Thank you for supporting Jamwa Star School.

Kindly ensure all outstanding balances are cleared on time.

</div>

</div>

<div class="section-buttons">

<button onclick="printStatement()">

🖨 Print Statement

</button>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

<script>

function calculateOfficialAmount(){

    let paymentType =
    document.getElementById('payment_type').value;

    let studentClass =
    document.getElementById('class').value;

    let term =
    document.getElementById('term').value;

    let amount = 0;

    if(paymentType == 'School Fees'){

        if(
            studentClass == 'Play Group' ||
            studentClass == 'PP1' ||
            studentClass == 'PP2'
        ){

            if(term == 'Term 1') amount = 8000;
            else if(term == 'Term 2') amount = 6000;
            else amount = 4000;
        }

        else if(
            studentClass == 'Grade 1' ||
            studentClass == 'Grade 2' ||
            studentClass == 'Grade 3'
        ){

            if(term == 'Term 1') amount = 8000;
            else amount = 6000;
        }

        else if(
            studentClass == 'Grade 4' ||
            studentClass == 'Grade 5' ||
            studentClass == 'Grade 6'
        ){

            if(term == 'Term 1') amount = 10000;
            else if(term == 'Term 2') amount = 8000;
            else amount = 6000;
        }

        else{

            if(term == 'Term 1') amount = 12000;
            else if(term == 'Term 2') amount = 10000;
            else amount = 8000;
        }
    }

    else if(paymentType == 'Transport'){

        amount = 3000;
    }

    else if(paymentType == 'Lunch'){

        amount = 2500;
    }

    else if(paymentType == 'Remedials'){

        amount = 2000;
    }

    else if(paymentType == 'Uniforms'){

        amount = 5000;
    }

    else if(paymentType == 'Textbooks'){

        amount = 3500;
    }

    document.getElementById('official_amount').value =
    amount;

    calculateBalance();
}

function calculateBalance(){

    let total =
    parseFloat(
    document.getElementById('official_amount').value
    ) || 0;

    let paid =
    parseFloat(
    document.getElementById('amount_paid').value
    ) || 0;

    document.getElementById('balance').value =
    total - paid;
}

function printStatement(){

    let content =
    document.getElementById('printStatement').innerHTML;

    let original =
    document.body.innerHTML;

    document.body.innerHTML = content;

    window.print();

    document.body.innerHTML = original;

    location.reload();
}

</script>

</body>
</html>