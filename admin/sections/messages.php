<?php

session_start();

include('../../db_connect.php');

require_once('../../vendor/autoload.php');

use AfricasTalking\SDK\AfricasTalking;

if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");

    exit();
}

/*
|--------------------------------------------------------------------------
AFRICA'S TALKING SETTINGS
|--------------------------------------------------------------------------
*/

$username = "sandbox";
$apiKey   = "YOUR_API_KEY";

/*
|--------------------------------------------------------------------------
START SDK
|--------------------------------------------------------------------------
*/

$AT = new AfricasTalking(
$username,
$apiKey
);

$sms = $AT->sms();

$message_sent = "";
$error_message = "";

/*
|--------------------------------------------------------------------------
SEND SMS
|--------------------------------------------------------------------------
*/

if(isset($_POST['send_sms'])){

    $send_type =
    $_POST['send_type'];

    $message =
    mysqli_real_escape_string(
    $conn,
    $_POST['message']
    );

    $numbers = [];

    /*
    |--------------------------------------------------------------------------
    SEND TO ALL PARENTS
    |--------------------------------------------------------------------------
    */

    if($send_type == 'all'){

        $parents =
        mysqli_query($conn, "

        SELECT *

        FROM parent_contacts

        ");

        while($parent =
        mysqli_fetch_assoc($parents)){

            $numbers[] =
            $parent['parent_phone'];
        }
    }

    /*
    |--------------------------------------------------------------------------
    SEND TO CLASS
    |--------------------------------------------------------------------------
    */

    elseif($send_type == 'class'){

        $class =
        $_POST['class'];

        $parents =
        mysqli_query($conn, "

        SELECT *

        FROM parent_contacts

        WHERE class='$class'

        ");

        while($parent =
        mysqli_fetch_assoc($parents)){

            $numbers[] =
            $parent['parent_phone'];
        }
    }

    /*
    |--------------------------------------------------------------------------
    SEND TO INDIVIDUAL
    |--------------------------------------------------------------------------
    */

    elseif($send_type == 'individual'){

        $parent_id =
        $_POST['parent_id'];

        $parent =
        mysqli_fetch_assoc(

        mysqli_query($conn, "

        SELECT *

        FROM parent_contacts

        WHERE id='$parent_id'

        ")

        );

        if($parent){

            $numbers[] =
            $parent['parent_phone'];
        }
    }

    /*
    |--------------------------------------------------------------------------
    SEND SMS
    |--------------------------------------------------------------------------
    */

    foreach($numbers as $phone){

        $phone = trim($phone);

        if(empty($phone)){

            continue;
        }

        /*
        ---------------------------------------
        FORMAT PHONE
        ---------------------------------------
        */

        if(substr($phone,0,1) == '0'){

            $phone =
            '254' .
            substr($phone,1);
        }

        try {

            $sms->send([

                'to' => $phone,

                'message' => $message

            ]);

        } catch (Exception $e) {

            $error_message =
            $e->getMessage();
        }
    }

    if($error_message == ''){

        $message_sent =
        "SMS Sent Successfully";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Bulk SMS</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

header{
    background:#800000;
    color:white;
    text-align:center;
    padding:20px;
    font-size:28px;
    font-weight:bold;
}

.container{
    width:95%;
    margin:auto;
    margin-top:30px;
}

.box{
    background:white;
    padding:25px;
    border-radius:10px;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

select,
textarea,
input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:5px;
}

textarea{
    height:180px;
    resize:none;
}

button{
    background:#800000;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#a52a2a;
}

.success{
    background:green;
    color:white;
    padding:12px;
    border-radius:5px;
    margin-bottom:20px;
}

.error{
    background:red;
    color:white;
    padding:12px;
    border-radius:5px;
    margin-bottom:20px;
}

.back-btn{
    margin-bottom:20px;
}

.back-btn a{
    background:#3498db;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

.hidden{
    display:none;
}

.info-box{
    background:#f1f1f1;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    line-height:2;
}

#suggestions div{
    padding:10px;
    border-bottom:1px solid #ddd;
    cursor:pointer;
}

#suggestions div:hover{
    background:#f1f1f1;
}

</style>

<script>

function toggleOptions(){

    let type =
    document.getElementById(
    'send_type'
    ).value;

    document.getElementById(
    'classBox'
    ).style.display = 'none';

    document.getElementById(
    'parentBox'
    ).style.display = 'none';

    if(type == 'class'){

        document.getElementById(
        'classBox'
        ).style.display = 'block';
    }

    if(type == 'individual'){

        document.getElementById(
        'parentBox'
        ).style.display = 'block';
    }
}

/*
|--------------------------------------------------------------------------
SEARCH STUDENT
|--------------------------------------------------------------------------
*/

document.addEventListener(

'DOMContentLoaded',

function(){

    let search =
    document.getElementById(
    'studentSearch'
    );

    let phone =
    document.getElementById(
    'parentPhone'
    );

    let parent_id =
    document.getElementById(
    'parent_id'
    );

    let suggestions =
    document.getElementById(
    'suggestions'
    );

    <?php

    $parents =
    mysqli_query($conn, "

    SELECT *

    FROM parent_contacts

    ORDER BY student_name ASC

    ");

    $parent_data = [];

    while($parent =
    mysqli_fetch_assoc($parents)){

        $parent_data[] = [

            'id' =>
            $parent['id'],

            'student_name' =>
            $parent['student_name'],

            'phone' =>
            $parent['parent_phone']

        ];
    }

    ?>

    let parents =
    <?= json_encode($parent_data) ?>;

    search.addEventListener(

    'keyup',

    function(){

        let value =
        this.value.toLowerCase();

        suggestions.innerHTML = '';

        if(value.length < 1){

            return;
        }

        parents.forEach(function(parent){

            if(

            parent.student_name
            .toLowerCase()
            .includes(value)

            ){

                let div =
                document.createElement(
                'div'
                );

                div.innerHTML =

                parent.student_name

                +

                ' - '

                +

                parent.phone;

                div.onclick =
                function(){

                    search.value =
                    parent.student_name;

                    phone.value =
                    parent.phone;

                    parent_id.value =
                    parent.id;

                    suggestions.innerHTML =
                    '';
                };

                suggestions.appendChild(div);
            }
        });

    });

});

</script>

</head>

<body>

<header>

📩 Bulk SMS System

</header>

<div class="container">

<div class="back-btn">

<a href="../dashboard.php">

⬅ Back

</a>

</div>

<div class="box">

<div class="info-box">

<b>SMS Provider:</b>
Africa's Talking

<br>

<b>Mode:</b>
Sandbox

</div>

<?php if($message_sent != ''){ ?>

<div class="success">

<?= $message_sent ?>

</div>

<?php } ?>

<?php if($error_message != ''){ ?>

<div class="error">

<?= $error_message ?>

</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>

Send Type

</label>

<select
name="send_type"
id="send_type"
onchange="toggleOptions()"
required>

<option value="">
Select Option
</option>

<option value="all">

All Parents

</option>

<option value="class">

Specific Class

</option>

<option value="individual">

Individual Parent

</option>

</select>

</div>

<div
class="form-group hidden"
id="classBox">

<label>

Select Class

</label>

<select name="class">

<option>Play Group</option>
<option>PP1</option>
<option>PP2</option>

<?php

for($i=1;$i<=9;$i++){

echo "<option>Grade $i</option>";

}

?>

</select>

</div>

<div
class="form-group hidden"
id="parentBox">

<label>

Type Student Name

</label>

<input
type="text"
id="studentSearch"
placeholder="Type Student Name">

<div
id="suggestions"
style="
background:white;
border:1px solid #ccc;
max-height:200px;
overflow:auto;
margin-top:5px;
"></div>

<br>

<input
type="hidden"
name="parent_id"
id="parent_id">

<input
type="text"
id="parentPhone"
placeholder="Phone Number"
readonly>

</div>

<div class="form-group">

<label>

Message

</label>

<textarea
name="message"
required
placeholder="Type your SMS here..."></textarea>

</div>

<button
type="submit"
name="send_sms">

Send SMS

</button>

</form>

</div>

</div>

</body>
</html>