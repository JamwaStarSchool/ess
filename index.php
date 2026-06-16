<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Excellent School System (ESS)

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

    background:#f4f7fb;

    overflow-x:hidden;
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

    transition:opacity 0.8s ease,
    visibility 0.8s ease;
}

.loader-content{

    text-align:center;

    color:white;
}

.loader-logo{

    width:120px;
    height:120px;

    border-radius:50%;

    background:
    linear-gradient(
    135deg,
    #ffd700,
    #ff9800
    );

    color:#111827;

    display:flex;

    justify-content:center;
    align-items:center;

    font-size:42px;

    font-weight:800;

    margin:auto;

    margin-bottom:25px;

    box-shadow:
    0 10px 30px rgba(255,215,0,0.5);

    animation:pulse 1.5s infinite;
}

.loader-content h2{

    font-size:34px;

    margin-bottom:10px;
}

.loader-content p{

    color:#ddd;

    margin-bottom:25px;

    font-size:16px;
}

.spinner{

    width:50px;
    height:50px;

    border:4px solid rgba(255,255,255,0.2);

    border-top:4px solid #ffd700;

    border-radius:50%;

    margin:auto;

    animation:spin 1s linear infinite;
}

/* HERO SECTION */

.hero{

    min-height:100vh;

    background:

    linear-gradient(
    135deg,
    rgba(15,23,42,0.85),
    rgba(128,0,0,0.75)
    ),

    url('https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1600');

    background-size:cover;
    background-position:center;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    text-align:center;

    padding:60px 20px 40px;

    position:relative;
}

/* GLOW EFFECT */

.hero::before{

    content:'';

    position:absolute;

    width:500px;
    height:500px;

    background:rgba(255,255,255,0.05);

    border-radius:50%;

    top:-150px;
    left:-150px;

    filter:blur(40px);
}

.hero::after{

    content:'';

    position:absolute;

    width:350px;
    height:350px;

    background:rgba(255,215,0,0.08);

    border-radius:50%;

    bottom:-120px;
    right:-120px;

    filter:blur(40px);
}

/* CONTENT */

.hero-content{

    position:relative;

    z-index:5;

    max-width:1100px;

    width:100%;
}

/* ESS BRANDING */

.system-badge{

    display:inline-block;

    background:
    linear-gradient(
    135deg,
    #ffd700,
    #ff9800
    );

    color:#111827;

    padding:16px 38px;

    border-radius:60px;

    font-size:18px;

    font-weight:800;

    letter-spacing:1px;

    margin-bottom:30px;

    box-shadow:
    0 10px 30px rgba(255,215,0,0.45);
}

/* TITLE */

.hero-content h1{

    color:white;

    font-size:72px;

    font-weight:800;

    margin-bottom:18px;

    text-shadow:0 5px 25px rgba(0,0,0,0.5);
}

.hero-content .tagline{

    color:#f1f5f9;

    font-size:21px;

    line-height:1.9;

    margin-bottom:60px;

    max-width:900px;

    margin-left:auto;
    margin-right:auto;
}

/* PORTALS */

.portal-container{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:35px;

    flex-wrap:wrap;
}

.portal-card{

    width:320px;

    padding:45px 35px;

    border-radius:28px;

    text-decoration:none;

    color:white;

    position:relative;

    overflow:hidden;

    transition:0.45s;

    box-shadow:0 18px 40px rgba(0,0,0,0.35);
}

.portal-card:hover{

    transform:translateY(-10px) scale(1.03);
}

.portal-card::before{

    content:'';

    position:absolute;

    width:220px;
    height:220px;

    background:rgba(255,255,255,0.12);

    border-radius:50%;

    top:-90px;
    right:-90px;
}

.portal-card h2{

    font-size:30px;

    margin-bottom:18px;

    position:relative;

    z-index:2;
}

.portal-card p{

    font-size:16px;

    line-height:1.8;

    color:#f3f3f3;

    position:relative;

    z-index:2;
}

/* COLORS */

.teacher{

    background:
    linear-gradient(
    135deg,
    #00b894,
    #0984e3
    );
}

.admin{

    background:
    linear-gradient(
    135deg,
    #ff512f,
    #dd2476
    );
}

/* FOOTER */

.footer{

    margin-top:60px;

    color:#e5e7eb;

    font-size:14px;

    text-align:center;

    position:relative;

    z-index:5;
}

.footer .number{

    margin-top:6px;

    font-size:12px;

    color:#d1d5db;
}

/* ANIMATIONS */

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

@media(max-width:768px){

.hero{

    padding-top:50px;
}

.hero-content h1{

    font-size:45px;
}

.hero-content .tagline{

    font-size:17px;
}

.portal-card{

    width:100%;
    max-width:340px;
}

.system-badge{

    font-size:15px;

    padding:14px 28px;
}

.loader-content h2{

    font-size:26px;
}

}

</style>

</head>

<body>

<!-- LOADING SCREEN -->

<div id="loader">

<div class="loader-content">

<div class="loader-logo">

ESS

</div>

<h2>

Excellent School System

</h2>

<p>

Loading Platform...

</p>

<div class="spinner"></div>

</div>

</div>

<!-- MAIN HERO -->

<section class="hero">

<div class="hero-content">

<div class="system-badge">

Excellent School System (ESS)

</div>

<h1>

Yian Star School

</h1>

<p class="tagline">

Smart CBC School Management Platform designed to simplify
school administration, improve efficiency and enhance
academic excellence through modern technology.

</p>

<div class="portal-container">

<a href="teacher/login_signup.php"
class="portal-card teacher">

<h2>

👨‍🏫 Teacher Portal

</h2>

<p>

Manage attendance, CBC results,
report cards, assessments and
classroom activities seamlessly.

</p>

</a>

<a href="admin/login.php"
class="portal-card admin">

<h2>

🛠 Admin Portal

</h2>

<p>

Manage finance, students,
teachers, reports, inventory
and school operations efficiently.

</p>

</a>

</div>

<div class="footer">

© 2025 Yian Star School • Powered By Excellent School System (ESS)

<div class="number">

0797753137

</div>

</div>

</div>

</section>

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
