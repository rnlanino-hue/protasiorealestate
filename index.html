<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username=$_POST['username'];
    $password=$_POST['password'];

    $query=mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    if(mysqli_num_rows($query)>0){

        $_SESSION['username']=$username;
        header("Location: dashboard.php");
        exit();

    }else{
        $error="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(
135deg,
#1e3a8a,
#2563eb,
#60a5fa
);
}

/* LOGIN CARD */

.login-box{
width:380px;
background:white;
padding:35px;
border-radius:25px;
box-shadow:0 12px 30px rgba(0,0,0,.15);
animation:fade .6s;
}

@keyframes fade{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* LOGO */

.logo{
text-align:center;
margin-bottom:25px;
}

.logo-circle{
width:80px;
height:80px;
background:#2563eb;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
margin:auto;
font-size:34px;
color:white;
box-shadow:0 6px 15px rgba(37,99,235,.4);
}

.logo h2{
margin-top:12px;
color:#1e3a8a;
}

.logo p{
color:#6b7280;
font-size:14px;
}

/* INPUTS */

.input-group{
margin-bottom:18px;
}

.input-group label{
display:block;
margin-bottom:6px;
color:#374151;
font-weight:600;
}

.input-group input{
width:100%;
padding:14px;
border:1px solid #d1d5db;
border-radius:12px;
outline:none;
transition:.3s;
font-size:14px;
}

.input-group input:focus{
border-color:#2563eb;
box-shadow:0 0 8px rgba(37,99,235,.2);
}

/* BUTTON */

button{
width:100%;
padding:14px;
background:#2563eb;
border:none;
border-radius:12px;
color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#1d4ed8;
transform:translateY(-2px);
}

/* ERROR */

.error{
background:#fee2e2;
color:#dc2626;
padding:12px;
border-radius:10px;
margin-bottom:15px;
text-align:center;
}

/* FOOTER */

.footer{
text-align:center;
margin-top:18px;
font-size:13px;
color:#6b7280;
}

@media(max-width:480px){

.login-box{
width:92%;
padding:25px;
}
}
</style>
</head>

<body>

<div class="login-box">

<div class="logo">

<div class="logo-circle">
🏠
</div>

<h2>Protasio Real Estate</h2>
<p>Management System</p>

</div>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<div class="input-group">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

</div>

<div class="input-group">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

</div>

<button name="login">
Login
</button>

</form>

<div class="footer">
© 2026 Protasio Real Estate Services
</div>

</div>

</body>
</html>
