<?php

session_start();
include('../../db_connect.php');

if (!isset($_SESSION['admin_id'])) {

    header('Location: ../login.php');
    exit();
}

$page = $_GET['page'] ?? 'statement';

/*
|--------------------------------------------------------------------------
RECORD EXPENSE
|--------------------------------------------------------------------------
*/

if(isset($_POST['record_expense'])){

    $description =
    mysqli_real_escape_string($conn,$_POST['description']);

    $category =
    mysqli_real_escape_string($conn,$_POST['category']);

    $amount =
    floatval($_POST['amount']);

    $paid_to =
    mysqli_real_escape_string($conn,$_POST['paid_to']);

    $approved_by =
    mysqli_real_escape_string($conn,$_POST['approved_by']);

    $expense_date =
    $_POST['expense_date'];

    mysqli_query($conn,

    "INSERT INTO expenses
    (
        description,
        category,
        amount,
        paid_to,
        approved_by,
        expense_date
    )

    VALUES
    (
        '$description',
        '$category',
        '$amount',
        '$paid_to',
        '$approved_by',
        '$expense_date'
    )");

    $success =
    "✅ Expense recorded successfully.";
}

/*
|--------------------------------------------------------------------------
TOTAL INCOME
|--------------------------------------------------------------------------
*/

$total_income_query = mysqli_query($conn,

"SELECT SUM(total_paid) AS total_income
FROM student_payments");

$total_income_row =
mysqli_fetch_assoc($total_income_query);

$total_income =
$total_income_row['total_income'] ?? 0;

/*
|--------------------------------------------------------------------------
TOTAL BALANCE
|--------------------------------------------------------------------------
*/

$total_balance_query = mysqli_query($conn,

"SELECT SUM(balance) AS total_balance
FROM student_payments");

$total_balance_row =
mysqli_fetch_assoc($total_balance_query);

$total_balance =
$total_balance_row['total_balance'] ?? 0;

/*
|--------------------------------------------------------------------------
TOTAL EXPENSES
|--------------------------------------------------------------------------
*/

$total_expense_query = mysqli_query($conn,

"SELECT SUM(amount) AS total_expenses
FROM expenses");

$total_expense_row =
mysqli_fetch_assoc($total_expense_query);

$total_expenses =
$total_expense_row['total_expenses'] ?? 0;

/*
|--------------------------------------------------------------------------
AVAILABLE MONEY
|--------------------------------------------------------------------------
*/

$available_balance =
$total_income - $total_expenses;

/*
|--------------------------------------------------------------------------
STATUS
|--------------------------------------------------------------------------
*/

if($available_balance > 0){

    $financial_status = "Stable";

} elseif($available_balance == 0){

    $financial_status = "Balanced";

} else {

    $financial_status = "Deficit";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Yian Financial Management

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

    background:#f4f6f9;

    padding:20px;
}

.container{

    max-width:1500px;

    margin:auto;
}

/*
|--------------------------------------------------------------------------
TOP BAR
|--------------------------------------------------------------------------
*/

.top-bar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;

    flex-wrap:wrap;
}

.back-btn{

    background:#800000;

    color:white;

    text-decoration:none;

    padding:12px 20px;

    border-radius:10px;

    font-weight:600;
}

.page-title{

    font-size:28px;

    color:#333;

    font-weight:700;
}

/*
|--------------------------------------------------------------------------
MENU CARDS
|--------------------------------------------------------------------------
*/

.card-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:20px;

    margin-bottom:30px;
}

.menu-card{

    background:white;

    border-radius:20px;

    padding:30px;

    text-decoration:none;

    color:#333;

    box-shadow:0 6px 15px rgba(0,0,0,0.08);

    transition:0.3s;

    border-left:6px solid #800000;
}

.menu-card:hover{

    transform:translateY(-5px);
}

.menu-card h2{

    margin-bottom:10px;

    color:#800000;
}

/*
|--------------------------------------------------------------------------
MAIN CARD
|--------------------------------------------------------------------------
*/

.card{

    background:white;

    border-radius:20px;

    padding:30px;

    box-shadow:0 6px 15px rgba(0,0,0,0.08);
}

/*
|--------------------------------------------------------------------------
SUMMARY BOX
|--------------------------------------------------------------------------
*/

.summary-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;

    margin-top:20px;
}

.summary-box{

    padding:25px;

    border-radius:15px;

    color:white;
}

.green{
    background:linear-gradient(135deg,#11998e,#38ef7d);
}

.red{
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
}

.orange{
    background:linear-gradient(135deg,#f7971e,#ffd200);
}

.blue{
    background:linear-gradient(135deg,#36d1dc,#5b86e5);
}

/*
|--------------------------------------------------------------------------
FORM
|--------------------------------------------------------------------------
*/

form{

    margin-top:20px;
}

input,
select{

    width:100%;

    padding:14px;

    margin-bottom:15px;

    border-radius:10px;

    border:1px solid #ccc;

    font-size:15px;
}

button{

    background:#800000;

    color:white;

    border:none;

    padding:14px 20px;

    border-radius:10px;

    font-weight:600;

    cursor:pointer;
}

/*
|--------------------------------------------------------------------------
TABLE
|--------------------------------------------------------------------------
*/

table{

    width:100%;

    border-collapse:collapse;

    margin-top:20px;
}

th, td{

    padding:14px;

    border-bottom:1px solid #ddd;

    text-align:left;
}

th{

    background:#800000;

    color:white;
}

tr:hover{

    background:#f9f9f9;
}

/*
|--------------------------------------------------------------------------
SUCCESS
|--------------------------------------------------------------------------
*/

.success{

    background:#d4edda;

    padding:15px;

    border-left:5px solid green;

    margin-bottom:20px;

    border-radius:10px;
}

/*
|--------------------------------------------------------------------------
RESPONSIVE
|--------------------------------------------------------------------------
*/

@media(max-width:768px){

    .top-bar{

        flex-direction:column;

        gap:15px;

        align-items:flex-start;
    }

    table{

        display:block;

        overflow-x:auto;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="top-bar">

<a href="../dashboard.php"
class="back-btn">

⬅ Back To Dashboard

</a>

<div class="page-title">

🏛 Financial Management

</div>

</div>

<?php if(isset($success)){ ?>

<div class="success">

<?= $success ?>

</div>

<?php } ?>

<!-- MENU -->

<div class="card-grid">

<a href="?page=statement"
class="menu-card">

<h2>🏦 Financial Statement</h2>

<p>View school financial summary.</p>

</a>

<a href="?page=breakdown"
class="menu-card">

<h2>📊 Expense Breakdown</h2>

<p>Track all school expenses.</p>

</a>

<a href="?page=record_expense"
class="menu-card">

<h2>📝 Record Expense</h2>

<p>Add new expense records.</p>

</a>

</div>

<!-- STATEMENT -->

<?php if($page == 'statement'){ ?>

<div class="card">

<h2>🏦 Financial Overview</h2>

<div class="summary-grid">

<div class="summary-box green">

<h3>Total Income</h3>

<h1>

Ksh <?= number_format($total_income,2) ?>

</h1>

</div>

<div class="summary-box red">

<h3>Total Balances</h3>

<h1>

Ksh <?= number_format($total_balance,2) ?>

</h1>

</div>

<div class="summary-box orange">

<h3>Total Expenses</h3>

<h1>

Ksh <?= number_format($total_expenses,2) ?>

</h1>

</div>

<div class="summary-box blue">

<h3>Available Balance</h3>

<h1>

Ksh <?= number_format($available_balance,2) ?>

</h1>

<p>

Status:
<?= $financial_status ?>

</p>

</div>

</div>

</div>

<?php } ?>

<!-- BREAKDOWN -->

<?php if($page == 'breakdown'){ ?>

<div class="card">

<h2>📊 Expense History</h2>

<table>

<tr>

<th>Date</th>
<th>Description</th>
<th>Category</th>
<th>Amount</th>
<th>Paid To</th>
<th>Approved By</th>

</tr>

<?php

$records = mysqli_query($conn,

"SELECT * FROM expenses
ORDER BY expense_date DESC");

while($r=mysqli_fetch_assoc($records)){

?>

<tr>

<td><?= $r['expense_date'] ?? 'N/A' ?></td>

<td><?= $r['description'] ?? 'N/A' ?></td>

<td><?= $r['category'] ?? 'N/A' ?></td>

<td>

Ksh <?= number_format($r['amount'] ?? 0,2) ?>

</td>

<td><?= $r['paid_to'] ?? 'N/A' ?></td>

<td><?= $r['approved_by'] ?? 'N/A' ?></td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

<!-- RECORD -->

<?php if($page == 'record_expense'){ ?>

<div class="card">

<h2>📝 Record Expense</h2>

<form method="POST">

<input
type="text"
name="description"
placeholder="Expense Description"
required>

<select name="category" required>

<option value="Salary">Salary</option>
<option value="Food">Food</option>
<option value="Transport">Transport</option>
<option value="Electricity">Electricity</option>
<option value="Internet">Internet</option>
<option value="Maintenance">Maintenance</option>
<option value="Repairs">Repairs</option>
<option value="School Supplies">School Supplies</option>
<option value="Other">Other</option>

</select>

<input
type="number"
name="amount"
placeholder="Amount"
required>

<input
type="text"
name="paid_to"
placeholder="Paid To">

<input
type="text"
name="approved_by"
placeholder="Approved By"
required>

<input
type="date"
name="expense_date"
value="<?= date('Y-m-d') ?>">

<button
type="submit"
name="record_expense">

💾 Save Expense

</button>

</form>

</div>

<?php } ?>

</div>

</body>
</html>