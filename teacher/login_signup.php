<?php
session_start();

include('../db_connect.php');

$error = "";
$success = "";

/*
|--------------------------------------------------------------------------
SIGN UP
|--------------------------------------------------------------------------
*/

if(isset($_POST['signup'])){

    $name =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['name'])
    );

    $username =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['username'])
    );

    $password =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['password'])
    );

    $check =
    mysqli_query($conn,

    "SELECT * FROM teachers
    WHERE username='$username'");

    if(mysqli_num_rows($check)>0){

        $error =
        "Username already exists.";

    }else{

        $insert =
        mysqli_query($conn,

        "INSERT INTO teachers
        (name,username,password,status)

        VALUES

        ('$name','$username','$password','pending')");

        if($insert){

            $success =
            "Account created successfully. Wait for admin approval.";

        }else{

            $error =
            "Failed to create account.";
        }
    }
}

/*
|--------------------------------------------------------------------------
LOGIN
|--------------------------------------------------------------------------
*/

if(isset($_POST['login'])){

    $username =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['username'])
    );

    $password =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['password'])
    );

    $query =
    mysqli_query($conn,

    "SELECT * FROM teachers
    WHERE username='$username'
    LIMIT 1");

    if(mysqli_num_rows($query)>0){

        $teacher =
        mysqli_fetch_assoc($query);

        /*
        |--------------------------------------------------------------------------
        CHECK APPROVAL
        |--------------------------------------------------------------------------
        */

        if($teacher['status'] != 'approved'){

            $error =
            "Your account is waiting for admin approval.";

        }else{

            /*
            |--------------------------------------------------------------------------
            PASSWORD CHECK
            |--------------------------------------------------------------------------
            */

            if($password == $teacher['password']){

                $_SESSION['teacher_id'] =
                $teacher['id'];

                $_SESSION['teacher_name'] =
                $teacher['name'];

                $_SESSION['teacher_username'] =
                $teacher['username'];

                header("Location: dashboard.php");
                exit();

            }else{

                $error =
                "Wrong password.";
            }
        }

    }else{

        $error =
        "Teacher account not found.";
    }
}

/*
|--------------------------------------------------------------------------
FORGOT PASSWORD
|--------------------------------------------------------------------------
*/

if(isset($_POST['reset'])){

    $username =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['username'])
    );

    $new_password =
    mysqli_real_escape_string(
    $conn,
    trim($_POST['new_password'])
    );

    $check =
    mysqli_query($conn,

    "SELECT * FROM teachers
    WHERE username='$username'
    LIMIT 1");

    if(mysqli_num_rows($check)>0){

        mysqli_query($conn,

        "UPDATE teachers
        SET password='$new_password'
        WHERE username='$username'");

        $success =
        "Password reset successfully.";

    }else{

        $error =
        "Teacher account not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

ESS Teacher Portal

</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:'Poppins',sans-serif;

height:100vh;

display:flex;
justify-content:center;
align-items:center;

background:
linear-gradient(
rgba(15,23,42,0.88),
rgba(128,0,0,0.80)
),

url('https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1600');

background-size:cover;
background-position:center;
}

.login-box{

width:460px;

padding:40px;

border-radius:25px;

background:rgba(255,255,255,0.08);

backdrop-filter:blur(14px);

border:1px solid rgba(255,255,255,0.1);

box-shadow:0 15px 40px rgba(0,0,0,0.4);

text-align:center;
}

.logo{

width:100px;
height:100px;

margin:auto;

border-radius:50%;

background:
linear-gradient(
135deg,
#ffd700,
#ff9800
);

display:flex;
justify-content:center;
align-items:center;

color:#111827;

font-size:42px;

font-weight:800;

margin-bottom:20px;
}

h2{

color:white;

margin-bottom:10px;

font-size:32px;
}

.subtitle{

color:#ddd;

margin-bottom:25px;
}

.tabs{

display:flex;

gap:10px;

margin-bottom:25px;
}

.tabs button{

flex:1;

padding:12px;

border:none;

border-radius:12px;

font-weight:700;

cursor:pointer;
}

.active{

background:#800000;

color:white;
}

.form-box{

display:none;
}

.show{

display:block;
}

.input-group{

margin-bottom:18px;

text-align:left;
}

.input-group label{

color:white;

display:block;

margin-bottom:8px;
}

.input-group input{

width:100%;

padding:15px;

border:none;

border-radius:14px;

background:rgba(255,255,255,0.1);

color:white;

outline:none;
}

.input-group input::placeholder{

color:#ddd;
}

.submit-btn{

width:100%;

padding:15px;

border:none;

border-radius:14px;

background:
linear-gradient(
135deg,
#ff512f,
#dd2476
);

color:white;

font-size:16px;

font-weight:700;

cursor:pointer;
}

.error{

background:rgba(255,0,0,0.15);

color:#ffb3b3;

padding:12px;

border-radius:12px;

margin-bottom:20px;
}

.success{

background:rgba(0,255,0,0.15);

color:#b6ffb6;

padding:12px;

border-radius:12px;

margin-bottom:20px;
}

.footer{

margin-top:25px;

color:#ccc;

font-size:13px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

ESS

</div>

<h2>

Teacher Portal

</h2>

<p class="subtitle">

Excellent School System

</p>

<?php if($error!=""){ ?>

<div class="error">

<?php echo $error; ?>

</div>

<?php } ?>

<?php if($success!=""){ ?>

<div class="success">

<?php echo $success; ?>

</div>

<?php } ?>

<div class="tabs">

<button
class="active"
onclick="showForm('loginForm',this)">

Login

</button>

<button
onclick="showForm('signupForm',this)">

Sign Up

</button>

<button
onclick="showForm('resetForm',this)">

Forgot Password

</button>

</div>

<!-- LOGIN -->

<div id="loginForm"
class="form-box show">

<form method="POST">

<div class="input-group">

<label>

Username

</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

</div>

<div class="input-group">

<label>

Password

</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

</div>

<button
type="submit"
name="login"
class="submit-btn">

Login

</button>

</form>

</div>

<!-- SIGNUP -->

<div id="signupForm"
class="form-box">

<form method="POST">

<div class="input-group">

<label>

Full Name

</label>

<input
type="text"
name="name"
placeholder="Enter Full Name"
required>

</div>

<div class="input-group">

<label>

Username

</label>

<input
type="text"
name="username"
placeholder="Create Username"
required>

</div>

<div class="input-group">

<label>

Password

</label>

<input
type="password"
name="password"
placeholder="Create Password"
required>

</div>

<button
type="submit"
name="signup"
class="submit-btn">

Create Account

</button>

</form>

</div>

<!-- RESET PASSWORD -->

<div id="resetForm"
class="form-box">

<form method="POST">

<div class="input-group">

<label>

Username

</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

</div>

<div class="input-group">

<label>

New Password

</label>

<input
type="password"
name="new_password"
placeholder="Enter New Password"
required>

</div>

<button
type="submit"
name="reset"
class="submit-btn">

Reset Password

</button>

</form>

</div>

<div class="footer">

ESS • Teacher Access Portal

</div>

</div>

<script>

function showForm(formId,btn){

let forms =
document.querySelectorAll('.form-box');

forms.forEach(form=>{
form.classList.remove('show');
});

document.getElementById(formId)
.classList.add('show');

let buttons =
document.querySelectorAll('.tabs button');

buttons.forEach(button=>{
button.classList.remove('active');
});

btn.classList.add('active');
}

</script>

</body>
</html>
```
