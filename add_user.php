<?php
include 'db.php';

$msg = "";

if(isset($_POST['save'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO users(username, password) VALUES(?, ?)");
    $stmt->bind_param("ss", $username, $password);	

    if($stmt->execute()){
        $msg = "User added successfully!";
    } else {
        $msg = "Failed to add user.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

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
background:linear-gradient(135deg,#1e3a8a,#2563eb,#60a5fa);
}

/* CARD */
.card{
width:380px;
background:#fff;
padding:30px;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,0.2);
animation:fade .5s ease;
}

@keyframes fade{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

/* HEADER */
.header{
text-align:center;
margin-bottom:20px;
}

.icon{
width:70px;
height:70px;
margin:auto;
background:#2563eb;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
font-size:30px;
color:white;
box-shadow:0 8px 20px rgba(37,99,235,0.4);
}

.header h2{
margin-top:10px;
color:#1e3a8a;
}

.header p{
color:#6b7280;
font-size:13px;
}

/* INPUT */
input{
width:100%;
padding:14px;
margin-top:10px;
border:1px solid #d1d5db;
border-radius:12px;
outline:none;
transition:0.3s;
font-size:14px;
}

input:focus{
border-color:#2563eb;
box-shadow:0 0 8px rgba(37,99,235,0.2);
}

/* BUTTON */
button{
width:100%;
margin-top:15px;
padding:14px;
background:#2563eb;
color:white;
border:none;
border-radius:12px;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#1d4ed8;
transform:translateY(-2px);
}

/* MESSAGE */
.msg{
background:#dcfce7;
color:#166534;
padding:10px;
border-radius:10px;
text-align:center;
margin-bottom:10px;
font-size:14px;
}

/* BACK BUTTON */
.back{
display:block;
text-align:center;
margin-top:12px;
font-size:13px;
color:#2563eb;
text-decoration:none;
}

.back:hover{
text-decoration:underline;
}

@media(max-width:480px){
.card{
width:92%;
}
}
</style>
</head>

<body>

<div class="card">

<div class="header">
<div class="icon">👤</div>
<h2>Add New User</h2>
<p>Create admin or staff account</p>
</div>

<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="save">Save User</button>

</form>

<a class="back" href="users.php">← Back to User List</a>

</div>

</body>
</html>