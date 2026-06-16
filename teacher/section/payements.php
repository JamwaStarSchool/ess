<?php

session_start();
include('../../db_connect.php');

if (!isset($_SESSION['teacher_id'])) {

    header('Location: ../login_signup.php');
    exit();
}

$class = $_GET['class'] ?? '';
$payment_type = $_GET['payment_type'] ?? '';

/* SAVE ALL PAYMENTS */

if(isset($_POST['bulk_save'])){

    $class = mysqli_real_escape_string(
        $conn,
        $_POST['class']
    );

    $payment_type = mysqli_real_escape_string(
        $conn,
        $_POST['payment_type']
    );

    $students = $_POST['student_name'];
    $amounts = $_POST['amount_paid'];
    $dates = $_POST['payment_date'];

    for($i=0; $i<count($students); $i++){

        $student_name =
        mysqli_real_escape_string(
            $conn,
            $students[$i]
        );

        $amount_paid =
        floatval($amounts[$i]);

        $payment_date =
        $dates[$i];

        if($amount_paid <= 0){
            continue;
        }

        /* OFFICIAL AMOUNTS */

        $official_amount = 0;

        if($payment_type == 'Transport'){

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

        /* CHECK EXISTING RECORD */

        $check = mysqli_query($conn,

            "SELECT *

            FROM student_payments

            WHERE student_name='$student_name'

            AND class='$class'

            AND payment_type='$payment_type'

            LIMIT 1"
        );

        if(mysqli_num_rows($check) > 0){

            $old = mysqli_fetch_assoc($check);

            $new_total_paid =
            $old['total_paid'] + $amount_paid;

            $new_balance =
            $official_amount - $new_total_paid;

            mysqli_query($conn,

                "UPDATE student_payments SET

                total_paid='$new_total_paid',
                balance='$new_balance'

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
                    '$amount_paid',
                    '$new_balance',
                    '$payment_date'
                )"
            );

        } else {

            $balance =
            $official_amount - $amount_paid;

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
                    '$amount_paid',
                    '$balance',
                    'Current',
                    '".date('Y')."',
                    '$payment_date'
                )"
            );

            $payment_id =
            mysqli_insert_id($conn);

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
                    '$amount_paid',
                    '$balance',
                    '$payment_date'
                )"
            );
        }
    }

    $success =
    "✅ All payments saved successfully.";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Teacher Student Payments</title>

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

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    margin-top:20px;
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
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#800000;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
    margin-top:15px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th, td{
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}

th{
    background:#800000;
    color:white;
}

.success{
    background:#d4edda;
    padding:12px;
    margin-bottom:15px;
    border-left:5px solid green;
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

.top-actions{
    display:flex;
    gap:15px;
    align-items:end;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.top-actions div{
    width:250px;
}

</style>

</head>
<body>

<div class="container">

<a href="../teacher_dashboard.php"
   class="back-btn">

⬅ Back

</a>

<div class="card">

<h2>

💰 Student Payments

</h2>

<?php
if(isset($success)){
echo "<div class='success'>$success</div>";
}
?>

<form method="GET">

<div class="form-grid">

<div>

<label>Select Class</label>

<select name="class" required>

<option value="">Select</option>

<option value="Play Group">Play Group</option>
<option value="PP1">PP1</option>
<option value="PP2">PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option value='Grade $i'";

if($class == "Grade $i"){
echo " selected";
}

echo ">

Grade $i

</option>";
}

?>

</select>

</div>

<div>

<label>Money For</label>

<select name="payment_type" required>

<option value="">Select</option>

<option value="Transport"
<?php if($payment_type=='Transport') echo 'selected'; ?>>
Transport
</option>

<option value="Lunch"
<?php if($payment_type=='Lunch') echo 'selected'; ?>>
Lunch
</option>

<option value="Remedials"
<?php if($payment_type=='Remedials') echo 'selected'; ?>>
Remedials
</option>

<option value="Uniforms"
<?php if($payment_type=='Uniforms') echo 'selected'; ?>>
Uniforms
</option>

<option value="Textbooks"
<?php if($payment_type=='Textbooks') echo 'selected'; ?>>
Textbooks
</option>

</select>

</div>

</div>

<button type="submit">

Load Students

</button>

</form>

</div>

<?php

if($class != '' && $payment_type != ''){

$students = mysqli_query($conn,

    "SELECT *

    FROM students

    WHERE class='$class'

    ORDER BY student_name ASC"
);

?>

<div class="card">

<h3>

<?= $payment_type ?> Payments -
<?= $class ?>

</h3>

<form method="POST">

<input type="hidden"
       name="bulk_save"
       value="1">

<input type="hidden"
       name="class"
       value="<?= $class ?>">

<input type="hidden"
       name="payment_type"
       value="<?= $payment_type ?>">

<div class="top-actions">

<div>

<label>

Default Amount For All Students

</label>

<input type="number"
       id="defaultAmount"
       placeholder="Enter amount">

</div>

<div>

<button type="button"
        onclick="applyAmountToAll()">

Apply Amount To All

</button>

</div>

<div>

<label>

Default Date For All

</label>

<input type="date"
       id="defaultDate"
       value="<?= date('Y-m-d') ?>">

</div>

<div>

<button type="button"
        onclick="applyDateToAll()">

Apply Date To All

</button>

</div>

</div>

<table>

<tr>

<th>Student</th>
<th>Amount Paying</th>
<th>Date</th>

</tr>

<?php

while($s=mysqli_fetch_assoc($students)){

?>

<tr>

<td>

<?= $s['student_name'] ?>

<input type="hidden"
       name="student_name[]"
       value="<?= $s['student_name'] ?>">

</td>

<td>

<input type="number"
       name="amount_paid[]"
       class="studentAmount"
       placeholder="0">

</td>

<td>

<input type="date"
       name="payment_date[]"
       class="studentDate"
       value="<?= date('Y-m-d') ?>">

</td>

</tr>

<?php } ?>

</table>

<button type="submit">

💾 Save All Payments

</button>

</form>

</div>

<?php

$from_date =
$_GET['from_date'] ?? date('Y-m-d');

$to_date =
$_GET['to_date'] ?? date('Y-m-d');

?>

<div class="card">

<h3>

📚 Payment Records

</h3>

<form method="GET">

<input type="hidden"
       name="class"
       value="<?= $class ?>">

<input type="hidden"
       name="payment_type"
       value="<?= $payment_type ?>">

<div class="form-grid">

<div>

<label>From Date</label>

<input type="date"
       name="from_date"
       value="<?= $from_date ?>">

</div>

<div>

<label>To Date</label>

<input type="date"
       name="to_date"
       value="<?= $to_date ?>">

</div>

</div>

<button type="submit">

Load Records

</button>

</form>

<?php

$today_records = mysqli_query($conn,

    "SELECT *

    FROM payment_transactions

    WHERE payment_type='$payment_type'

    AND class='$class'

    AND payment_date BETWEEN
    '$from_date'
    AND
    '$to_date'

    ORDER BY payment_date DESC"
);

$total_query = mysqli_query($conn,

    "SELECT SUM(amount_paid) AS total

    FROM payment_transactions

    WHERE payment_type='$payment_type'

    AND class='$class'

    AND payment_date BETWEEN
    '$from_date'
    AND
    '$to_date'"
);

$total_row =
mysqli_fetch_assoc($total_query);

?>

<div class="summary-box">

<strong>

💰 Total Collected:

</strong>

<span class="green">

Ksh <?= number_format($total_row['total'] ?? 0,2) ?>

</span>

</div>

<table>

<tr>

<th>Student</th>
<th>Payment Type</th>
<th>Amount Paid</th>
<th>Balance After Payment</th>
<th>Date</th>

</tr>

<?php

while($r=mysqli_fetch_assoc($today_records)){

echo "

<tr>

<td>{$r['student_name']}</td>

<td>{$r['payment_type']}</td>

<td>Ksh ".number_format($r['amount_paid'],2)."</td>

<td>Ksh ".number_format($r['balance_after_payment'],2)."</td>

<td>{$r['payment_date']}</td>

</tr>

";
}

?>

</table>

</div>

<?php } ?>

</div>

<script>

function applyAmountToAll(){

    let amount =
    document.getElementById('defaultAmount').value;

    let fields =
    document.querySelectorAll('.studentAmount');

    fields.forEach(function(field){

        field.value = amount;
    });
}

function applyDateToAll(){

    let date =
    document.getElementById('defaultDate').value;

    let fields =
    document.querySelectorAll('.studentDate');

    fields.forEach(function(field){

        field.value = date;
    });
}

</script>

</body>
</html>