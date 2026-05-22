<?php
include 'auth.php';
include 'db.php';

if(isset($_POST['save'])){
    $name=$_POST['client_name'];
    $contact=$_POST['contact'];
    $address=$_POST['address'];
    $lot=$_POST['lot_number'];

    mysqli_query($conn,"
        INSERT INTO clients(client_name, contact, address, lot_number)
        VALUES('$name', '$contact', '$address', '$lot')
    ");
}

if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['client_name'];
    $contact=$_POST['contact'];
    $address=$_POST['address'];
    $lot=$_POST['lot_number'];

    mysqli_query($conn,"
        UPDATE clients
        SET client_name='$name',
            contact='$contact',
            address='$address',
            lot_number='$lot'
        WHERE id='$id'
    ");
}

if(isset($_GET['delete'])){
    $id=$_GET['delete'];

    mysqli_query($conn,"
    DELETE FROM clients
    WHERE id='$id'");
}

$edit=false;

if(isset($_GET['edit'])){
    $edit=true;
    $id=$_GET['edit'];

    $res2=mysqli_query($conn,"
    SELECT * FROM clients
    WHERE id='$id'");

    $row2=mysqli_fetch_assoc($res2);
}

if(isset($_POST['search'])){
    $txt=$_POST['searchtxt'];

    $res=mysqli_query($conn,"
    SELECT * FROM clients
    WHERE client_name LIKE '%$txt%'
    OR contact LIKE '%$txt%'");
}else{
    $res=mysqli_query($conn,"
    SELECT * FROM clients");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Clients</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f3f4f6;
padding:25px;
}

.container{
max-width:1300px;
margin:auto;
}

.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.top a{
text-decoration:none;
background:#2563eb;
color:white;
padding:10px 15px;
border-radius:8px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
margin-bottom:20px;
}

h2{
color:#1e3a8a;
margin-bottom:15px;
}

input,select{
width:100%;
padding:12px;
margin:8px 0;
border:1px solid #ccc;
border-radius:8px;
}

button{
padding:12px 18px;
border:none;
border-radius:8px;
cursor:pointer;
color:white;
}

.save{
background:#2563eb;
}

.search{
background:#0f766e;
}

table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:12px;
}

th{
background:#1e3a8a;
color:white;
}

th,td{
padding:14px;
border-bottom:1px solid #ddd;
text-align:left;
}

tr:hover{
background:#f9fafb;
}

.edit{
background:#16a34a;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

.del{
background:#dc2626;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:15px;
}

.back-btn{
background:#6b7280;
color:white;
padding:10px 15px;
border-radius:8px;
text-decoration:none;
margin-right:10px;
}

.back-btn:hover{
background:#4b5563;
}
</style>

</head>
<body>

<div class="container">

<div class="top">
<h2>Client Management</h2>
<a class="btn blue" href="dashboard.php">Dashboard</a>
</div>

<div class="card">

<form method="POST">

<input type="hidden"
name="id"
value="<?php echo $edit?$row2['id']:'';?>">

<input type="text"
name="client_name"
placeholder="Client Name"
value="<?php echo $edit?$row2['client_name']:'';?>"
required>

<input type="text"
name="contact"
placeholder="Contact Number"
value="<?php echo $edit?$row2['contact']:'';?>"
required>

<input type="text"
name="address"
placeholder="Address"
value="<?php echo $edit?$row2['address']:'';?>"
required>

<input type="text"
name="lot_number"
placeholder="Lot Number"
value="<?php echo $edit?$row2['lot_number']:'';?>"
required>

<?php if($edit){ ?>

<button class="save" name="update">
Update Client
</button>

<?php } else { ?>

<button class="save" name="save">
Add Client
</button>

<?php } ?>

<a href="javascript:history.back()" class="back-btn">Back</a>

</form>

</div>

<div class="card">

<form method="POST">
<input type="text"
name="searchtxt"
placeholder="Search Client">

<button class="search"
name="search">
Search
</button>
</form>

</div>

<div class="card">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Contact</th>
<th>Address</th>
<th>LotNumber</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['client_name']; ?></td>

<td><?php echo $row['contact']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['lot_number']; ?></td>

<td>

<a class="edit"
href="?edit=<?php echo $row['id']; ?>">
Edit
</a>

<a class="del"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete client?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>