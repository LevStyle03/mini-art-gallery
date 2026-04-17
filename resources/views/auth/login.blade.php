<!DOCTYPE html>
<html>
<head>

<title>Login | Canlevart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>

body{
height:100vh;
margin:0;
display:flex;
font-family:sans-serif;
}

/* LEFT IMAGE */

.left{
width:40%;
background-image:url("/images/login.jpg");
background-size:cover;
background-position:center left;
position:relative;
display:flex;
align-items:center;
justify-content:flex-start;
padding-left:40px;
}

/* overlay supaya teks lebih jelas */

.left::before{
content:"";
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.15);
}

/* TEXT CONTAINER */

.logo-text{
position:relative;
z-index:2;
display:flex;
flex-direction:column;
align-items:flex-start;
}

/* CANLEV */

.canlev{
writing-mode: vertical-rl;
transform: rotate(180deg);
font-size:70px;
color:white;
letter-spacing:6px;
font-family:'Bebas Neue', sans-serif;
}

/* ART */

.art{
writing-mode: vertical-rl;
transform: rotate(180deg);
font-size:65px;
color:white;
font-family:'Playfair Display', serif;
margin-top:10px;
}

/* RIGHT LOGIN */

.right{
width:60%;
background:#CEC7B9;
display:flex;
align-items:center;
justify-content:center;
}

.login-box{
width:380px;
padding:40px;
border:3px solid #b9a813;
border-radius:25px;
background:rgb(255, 255, 255);
}

.login-title{
text-align:center;
color:#585845;
font-weight:bold;
margin-bottom:30px;
letter-spacing:2px;
}

.form-control{
margin-bottom:20px;
}

.btn-login{
background:#aaa76d;
color:white;
border-radius:30px;
width:100%;
margin-bottom:10px;
}

.btn-register{
background:#a1a46996;
color:white;
border-radius:30px;
width:100%;
}

</style>

</head>

<body>

<div class="left">

<div class="logo-text">
<div class="art">ART</div>
<div class="canlev">CANLEV</div>
</div>

</div>

<div class="right">

<div class="login-box">

<h3 class="login-title">LOGIN</h3>

<form method="POST" action="/login">

@csrf

<label>Email</label>
<input type="email" name="email" class="form-control" placeholder="Email">

<label>Password</label>
<input type="password" name="password" class="form-control" placeholder="Password">

<button class="btn btn-login">Login</button>

<a href="/register" class="btn btn-register">Register</a>

</form>

</div>

</div>

</body>
</html>