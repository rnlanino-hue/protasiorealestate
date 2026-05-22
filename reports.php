<?php
include 'auth.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports Center</title>

<style>
body{
font-family:'Segoe UI';
background:#f3f4f6;
padding:30px;
}

.container{
max-width:900px;
margin:auto;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
margin-bottom:20px;
}

a{
display:block;
background:#2563eb;
color:white;
padding:15px;
text-decoration:none;
border-radius:10px;
margin:12px 0;
font-size:18px;
}

a:hover{
background:#1d4ed8;
}
</style>
</head>
<body>

<div class="container">

<div class="card">

<h2>Reports Center</h2>

<a href="property_report.php">
🏢 Property Report
</a>

<a href="client_report.php">
👥 Client Report
</a>

<a href="payment_report.php">
💳 Payment Report
</a>

<a href="dashboard.php">
← Dashboard
</a>

</div>

</div>

</body>
</html>