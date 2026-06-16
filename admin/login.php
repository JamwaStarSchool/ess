<?php
session_start();

include('../db_connect.php');

$error = "";

/*
|--------------------------------------------------------------------------
ADMIN LOGIN
|--------------------------------------------------------------------------
*/

if(isset($_POST['login'])){

    $username =
    trim($_POST['username']);

    $password =
    trim($_POST['password']);

    $sql =
    "SELECT * FROM admin
    WHERE username='$username'
    LIMIT 1";

    $query =
    mysqli_query($conn,$sql);

    if(mysqli_num_rows($query)>0){

        $admin =
        mysqli_fetch_assoc($query);

        if($password == $admin['password']){

            $_SESSION['admin_id'] =
            $admin['id'];

            $_SESSION['admin_username'] =
            $admin['username'];

            header("Location: dashboard.php");
            exit();

        }else{

            $error =
            "Wrong password.";
        }

    }else{

        $error =
        "Admin account does not exist.";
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

ESS Admin Portal

</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Poppins',sans-serif;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:

    linear-gradient(
    rgba(15,23,42,0.88),
    rgba(128,0,0,0.80)
    ),

    url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1600');

    background-size:cover;
    background-position:center;

    overflow:hidden;

    position:relative;
}

/* TOP BRAND */

.top-brand{

    position:absolute;

    top:25px;
    left:30px;

    z-index:999;

    background:
    linear-gradient(
    135deg,
    #ffd700,
    #ff9800
    );

    color:#111827;

    padding:14px 28px;

    border-radius:50px;

    font-size:14px;

    font-weight:800;

    letter-spacing:1px;

    box-shadow:
    0 8px 25px rgba(255,215,0,0.35);
}

/* LOADER */

#loader{

    position:fixed;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:
    linear-gradient(
    135deg,
    #0f172a,
    #800000
    );

    display:flex;

    justify-content:center;
    align-items:center;

    z-index:99999;

    transition:0.8s ease;
}

.loader-content{

    text-align:center;

    color:white;
}

.loader-logo{

    width:130px;
    height:130px;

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

    margin:auto;

    font-size:50px;

    font-weight:900;

    color:#111827;

    margin-bottom:30px;

    box-shadow:
    0 10px 35px rgba(255,215,0,0.5);

    animation:pulse 1.5s infinite;
}

.loader-content h2{

    font-size:38px;

    margin-bottom:10px;
}

.loader-content p{

    color:#ddd;

    font-size:17px;

    letter-spacing:1px;
}

.spinner{

    width:55px;
    height:55px;

    border:4px solid rgba(255,255,255,0.2);

    border-top:4px solid #ffd700;

    border-radius:50%;

    margin:auto;

    margin-top:25px;

    animation:spin 1s linear infinite;
}

/* LOGIN BOX */

.login-box{

    width:450px;

    background:
    linear-gradient(
    135deg,
    rgba(255,255,255,0.12),
    rgba(255,255,255,0.04)
    );

    backdrop-filter:blur(15px);

    border-radius:30px;

    padding:45px;

    box-shadow:0 20px 50px rgba(0,0,0,0.45);

    position:relative;

    overflow:hidden;

    z-index:10;
}

/* WATERMARK */

.watermark{

    position:absolute;

    top:50%;

    left:50%;

    transform:
    translate(-50%,-50%);

    font-size:180px;

    font-weight:900;

    color:rgba(255,255,255,0.03);

    z-index:0;

    pointer-events:none;

    user-select:none;

    letter-spacing:15px;
}

/* BRAND */

.brand{

    position:relative;

    z-index:2;

    display:inline-block;

    background:
    linear-gradient(
    135deg,
    #ffd700,
    #ff9800
    );

    color:#111827;

    padding:18px 28px;

    border-radius:22px;

    margin-bottom:30px;

    box-shadow:
    0 10px 25px rgba(255,215,0,0.25);
}

.ess-big{

    display:block;

    font-size:58px;

    font-weight:900;

    line-height:1;

    letter-spacing:4px;
}

.ess-small{

    display:block;

    margin-top:8px;

    font-size:13px;

    letter-spacing:1px;

    font-weight:700;
}

/* TITLES */

h2{

    position:relative;

    z-index:2;

    color:white;

    font-size:38px;

    margin-bottom:12px;

    font-weight:800;
}

.login-text{

    position:relative;

    z-index:2;

    color:#ffd700;

    font-size:15px;

    margin-bottom:30px;

    font-weight:600;

    line-height:1.8;
}

/* INPUTS */

.input-group{

    position:relative;

    z-index:2;

    margin-bottom:20px;
}

.input-group label{

    display:block;

    color:white;

    margin-bottom:8px;

    font-size:14px;
}

.input-group input{

    width:100%;

    padding:16px;

    border:none;

    border-radius:14px;

    background:rgba(255,255,255,0.12);

    color:white;

    outline:none;

    font-size:15px;
}

.input-group input::placeholder{

    color:#ddd;
}

/* BUTTON */

.submit-btn{

    position:relative;

    z-index:2;

    width:100%;

    padding:16px;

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

    transition:0.3s;
}

.submit-btn:hover{

    transform:translateY(-3px);
}

/* ERROR */

.error{

    position:relative;

    z-index:2;

    background:rgba(255,0,0,0.15);

    color:#ffb3b3;

    padding:13px;

    border-radius:12px;

    margin-bottom:20px;
}

/* FOOTER */

.footer{

    position:relative;

    z-index:2;

    margin-top:25px;

    text-align:center;

    color:#ddd;

    font-size:13px;

    line-height:1.9;
}

/* ANIMATION */

@keyframes spin{

100%{
transform:rotate(360deg);
}

}

@keyframes pulse{

0%{
transform:scale(1);
}

50%{
transform:scale(1.08);
}

100%{
transform:scale(1);
}

}

/* MOBILE */

@media(max-width:550px){

.login-box{

    width:95%;

    padding:35px 25px;
}

.top-brand{

    left:50%;
    transform:translateX(-50%);
}

.watermark{

    font-size:120px;
}

h2{

    font-size:30px;
}

}

</style>

</head>

<body>

<!-- TOP BRAND -->

<div class="top-brand">

ESS • Excellent School System

</div>

<!-- LOADER -->

<div id="loader">

<div class="loader-content">

<div class="loader-logo">

ESS

</div>

<h2>

Excellent School System

</h2>

<p>

Initializing ESS Admin Environment...

</p>

<div class="spinner"></div>

</div>

</div>

<!-- LOGIN BOX -->

<div class="login-box">

<div class="watermark">

ESS

</div>

<div class="brand">

<span class="ess-big">

ESS

</span>

<span class="ess-small">

Excellent School System

</span>

</div>

<h2>

ESS Admin Portal

</h2>

<p class="login-text">

Secure administrator access to
Excellent School System (ESS)

</p>

<?php if($error!=""){ ?>

<div class="error">

<?php echo $error; ?>

</div>

<?php } ?>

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

Login to ESS

</button>

</form>

<div class="footer">

ESS • Smart CBC School Management Platform

<br>

0797753137

</div>

</div>

<script>

window.addEventListener("load", function(){

    setTimeout(function(){

        document.getElementById("loader").style.opacity = "0";

        document.getElementById("loader").style.visibility = "hidden";

    }, 1800);

});

</script>

</body>
</html>
```
