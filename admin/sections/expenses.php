<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

if (isset($_POST['add_expense'])) {

    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $department = mysqli_real_escape_string($conn,$_POST['department']);

    $amount = (float) $_POST['amount'];

    $expense_date = $_POST['expense_date'];

    $approved_by = mysqli_real_escape_string(
        $conn,
        $_POST['approved_by']
    );

    $query = "INSERT INTO expenses
    (
        description,
        department,
        amount,
        expense_date,
        approved_by
    )

    VALUES
    (
        '$description',
        '$department',
        '$amount',
        '$expense_date',
        '$approved_by'
    )";

    if (mysqli_query($conn, $query)) {

        $success = "✅ Expense recorded successfully!";

    } else {

        $error = "❌ Error: " . mysqli_error($conn);
    }
}
?>