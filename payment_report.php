<?php
include 'auth.php';
include 'db.php';

$res=mysqli_query($conn,
"SELECT * FROM payments");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Report</title>

<style>
body{
font-family:'Segoe UI';
background:#f3f4f6;
padding:25px;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.btns{
display:flex;
gap:10px;
align-items:center;
}

.btns a,
.btns button{
text-decoration:none;
padding:10px 15px;
border-radius:8px;
color:white;
border:none;
cursor:pointer;
font-size:14px;
transition:0.2s;
}

.btns a:hover,
.btns button:hover{
transform:translateY(-1px);
opacity:0.9;
}

.dashboard{
background:#2563eb;
}

.reports{
background:#0f766e;
}

.print{
background:#16a34a;
padding:10px 15px;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th{
background:#1e3a8a;
color:white;
}

th,td{
padding:12px;
border:1px solid #ddd;
}

@media print{
.top{
display:none;
}
}
</style>
</head>
<body>

<div class="card">

<div class="report-header">

<div class="logo">
🏠
</div>

<div class="company">

<h3>
Protasio Real Estate Services
</h3>

<p>
Real Estate Management System
</p>

<p>
Date:
<?php echo date("F d, Y"); ?>
</p>

</div>

</div>

<div class="top">

<h2>💳 Payment Report</h2>

<div class="btns">

<a class="reports"
href="reports.php">
Reports
</a>

<button class="print"
onclick="window.print()">
To Print
</button>

</div>

</div>

<table>

<tr>
<th>ID</th>
<th>Client</th>
<th>Property</th>
<th>Total</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['client']; ?></td>
<td><?php echo $row['property_name']; ?></td>
<td>₱<?php echo number_format($row['total_price'],2); ?></td>
<td>₱<?php echo number_format($row['paid_amount'],2); ?></td>
<td>₱<?php echo number_format($row['balance'],2); ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>