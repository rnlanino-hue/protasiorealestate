<?php
include 'auth.php';
include 'db.php';

$prop=mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM properties"));

$client=mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM clients"));

$pay=mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM payments"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f3f4f6;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:250px;
height:100vh;
background:#111827;
position:fixed;
padding:25px;
color:white;
}

.logo{
font-size:22px;
font-weight:bold;
margin-bottom:30px;
color:#60a5fa;
}

.sidebar a{
display:block;
padding:14px;
margin:8px 0;
text-decoration:none;
color:#e5e7eb;
border-radius:10px;
transition:.3s;
}

.sidebar a:hover{
background:#2563eb;
transform:translateX(5px);
}

/* MAIN */

.main{
margin-left:250px;
width:100%;
padding:25px;
}

/* NAVBAR */

.navbar{
background:white;
padding:18px 25px;
border-radius:14px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.user{
font-weight:600;
color:#1f2937;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
gap:20px;
margin-bottom:25px;
}

.card{
padding:25px;
border-radius:18px;
color:white;
box-shadow:0 8px 20px rgba(0,0,0,.1);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.blue{
background:linear-gradient(135deg,#2563eb,#3b82f6);
}

.green{
background:linear-gradient(135deg,#059669,#10b981);
}

.orange{
background:linear-gradient(135deg,#d97706,#f59e0b);
}

.card h2{
font-size:16px;
margin-bottom:10px;
}

.card h1{
font-size:38px;
}

/* CHART */

.chartbox{
background:white;
padding:25px;
border-radius:18px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
}

/* MOBILE */

@media(max-width:768px){

.sidebar{
width:70px;
padding:10px;
}

.logo{
font-size:14px;
}

.sidebar a{
font-size:12px;
padding:10px;
}

.main{
margin-left:70px;
}
}
</style>
</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">
<h3>Protasio Real Estate System</h3>
</div>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="properties.php">🏢 Properties</a>
<a href="clients.php">👥 Clients</a>
<a href="payments.php">💳 Payments</a>
<a href="reports.php">📄 Reports</a>
<a href="logout.php">🚪 Logout</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- NAVBAR -->

<div class="navbar">

<h2>Dashboard</h2>

<div class="user">
Welcome,
<?php echo $_SESSION['username']; ?>
</div>

</div>

<!-- CARDS -->

<div class="cards">

<div class="card blue">
<h2>Total Properties</h2>
<h1><?php echo $prop; ?></h1>
</div>

<div class="card green">
<h2>Total Clients</h2>
<h1><?php echo $client; ?></h1>
</div>

<div class="card orange">
<h2>Total Payments</h2>
<h1><?php echo $pay; ?></h1>
</div>

</div>

<!-- CHART -->

<div class="chartbox">

<h3>System Statistics</h3>
<br>

<canvas id="chart"></canvas>

</div>

</div>

<script>
const ctx=document.getElementById('chart');

new Chart(ctx,{
type:'bar',
data:{
labels:[
'Properties',
'Clients',
'Payments'
],
datasets:[{
label:'Records',
data:[
<?php echo $prop;?>,
<?php echo $client;?>,
<?php echo $pay;?>
],
backgroundColor:[
'#2563eb',
'#10b981',
'#f59e0b'
]
}]
},
options:{
responsive:true
}
});
</script>

</body>
</html>