<?php

session_start();

include('../../db_connect.php');

?>

<!DOCTYPE html>
<html>

<head>

<title>

Inventory Dashboard

</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<style>

*{

margin:0;
padding:0;
box-sizing:border-box;

}

body{

font-family:'Segoe UI';
background:#f4f6f9;
padding:20px;

}

.top-bar{

background:white;
padding:20px;
border-radius:12px;
margin-bottom:20px;

display:flex;
justify-content:space-between;
align-items:center;

box-shadow:
0 2px 10px rgba(0,0,0,0.1);

}

.back-btn{

background:#3498db;
color:white;
padding:10px 20px;
border-radius:6px;
text-decoration:none;

}

.dashboard{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(240px,1fr));

gap:20px;

}

.card{

padding:30px;
border-radius:15px;
color:white;
text-decoration:none;
font-size:20px;
font-weight:bold;

box-shadow:
0 4px 10px rgba(0,0,0,0.15);

transition:0.3s;

}

.card:hover{

transform:translateY(-5px);

}

.green{

background:#27ae60;

}

.blue{

background:#3498db;

}

.orange{

background:#f39c12;

}

.red{

background:#e74c3c;

}

.purple{

background:#8e44ad;

}

.teal{

background:#16a085;

}

.dark{

background:#2c3e50;

}

.maroon{

background:#800000;

}

@media(max-width:768px){

.dashboard{

grid-template-columns:1fr;

}

.top-bar{

flex-direction:column;
gap:15px;

}

}

</style>

</head>

<body>

<!-- TOP -->

<div class="top-bar">

<h2>

🏫 School Inventory System

</h2>

<a
href="../dashboard.php"
class="back-btn">

⬅ Back to Dashboard

</a>

</div>

<!-- DASHBOARD CARDS -->

<div class="dashboard">

<!-- ADD INVENTORY -->

<a
href="add_inventory.php"
class="card green">

➕ Add Inventory

</a>

<!-- VIEW INVENTORY -->

<a
href="view_inventory.php"
class="card blue">

📋 View Inventory

</a>

<!-- SUMMARY -->

<a
href="inventory_summary.php"
class="card orange">

📊 Inventory Summary

</a>

<!-- CATEGORIES -->

<a
href="inventory_categories.php"
class="card purple">

🏷 Inventory Categories

</a>

<!-- DAMAGED ITEMS -->

<a
href="damaged_inventory.php"
class="card red">

🛠 Damaged Items

</a>

<!-- ISSUED ITEMS -->

<a
href="issued_inventory.php"
class="card teal">

📦 Issued Inventory

</a>

<!-- LOW STOCK -->

<a
href="low_stock.php"
class="card dark">

⚠ Low Stock Items

</a>

<!-- REPORTS -->

<a
href="inventory_reports.php"
class="card maroon">

📑 Inventory Reports

</a>

</div>

</body>
</html>