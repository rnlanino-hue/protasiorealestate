<?php
include 'auth.php';
include 'db.php';

$edit=false;
$row2=[];

/* ADD */

if(isset($_POST['save'])){

    $name=$_POST['property_name'];
    $price=$_POST['price'];
    $type=$_POST['type'];
    $status=$_POST['status'];

    mysqli_query($conn,"
    INSERT INTO properties(
    property_name,
    price,
    type,
    status
    )
    VALUES(
    '$name',
    '$price',
    '$type',
    '$status'
    )");
}

/* UPDATE */

if(isset($_POST['update'])){

    $id=$_POST['id'];
    $name=$_POST['property_name'];
    $price=$_POST['price'];
    $type=$_POST['type'];
    $status=$_POST['status'];

    mysqli_query($conn,"
    UPDATE properties
    SET property_name='$name',
    price='$price',
    type='$type',
    status='$status'
    WHERE id='$id'");
}

/* DELETE */

if(isset($_GET['delete'])){

    $id=$_GET['delete'];

    mysqli_query($conn,"
    DELETE FROM properties
    WHERE id='$id'");
}

/* EDIT */

if(isset($_GET['edit'])){

    $edit=true;
    $id=$_GET['edit'];

    $res2=mysqli_query($conn,"
    SELECT * FROM properties
    WHERE id='$id'");

    $row2=mysqli_fetch_assoc($res2);
}

/* SEARCH */

if(isset($_POST['search'])){

    $txt=$_POST['searchtxt'];

    $res=mysqli_query($conn,"
    SELECT * FROM properties
    WHERE property_name LIKE '%$txt%'
    OR type LIKE '%$txt%'
    OR status LIKE '%$txt%'");

}else{

    $res=mysqli_query($conn,"
    SELECT * FROM properties");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Properties</title>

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

.status{
padding:6px 12px;
border-radius:20px;
font-size:13px;
color:white;
}

.available{
background:#16a34a;
}

.sold{
background:#dc2626;
}

.reserved{
background:#d97706;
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
<h2>Property Management</h2>
<a href="dashboard.php">Dashboard</a>
</div>

<!-- FORM -->

<div class="card">

<form method="POST">

<input type="hidden"
name="id"
value="<?php echo $edit?($row2['id']??''):'';?>">

<input type="text"
name="property_name"
placeholder="Property Name"
value="<?php echo $edit?($row2['property_name']??''):'';?>"
required>

<input type="number"
name="price"
placeholder="Property Price"
value="<?php echo $edit?($row2['price']??''):'';?>"
required>

<select name="type" required>
<option value="">Property Type</option>

<option value="Lot"
<?php if(($row2['type']??'')=='Lot') echo 'selected'; ?>>
Lot
</option>

<option value="House and Lot"
<?php if(($row2['type']??'')=='House and Lot') echo 'selected'; ?>>
House and Lot
</option>

<option value="Condo"
<?php if(($row2['type']??'')=='Condo') echo 'selected'; ?>>
Condo
</option>

</select>

<select name="status" required>

<option value="">Status</option>

<option value="Available"
<?php if(($row2['status']??'')=='Available') echo 'selected'; ?>>
Available
</option>

<option value="Sold"
<?php if(($row2['status']??'')=='Sold') echo 'selected'; ?>>
Sold
</option>

<option value="Reserved"
<?php if(($row2['status']??'')=='Reserved') echo 'selected'; ?>>
Reserved
</option>

</select>

<?php if($edit){ ?>

<button class="save" name="update">
Update Property
</button>

<?php } else { ?>

<button class="save" name="save">
Add Property
</button>

<?php } ?>

<a href="javascript:history.back()" class="back-btn">Back</a>

</form>

</div>

<!-- SEARCH -->

<div class="card">

<form method="POST">

<input type="text"
name="searchtxt"
placeholder="Search Property">

<button class="search"
name="search">
Search
</button>

</form>

</div>

<!-- TABLE -->

<div class="card">

<table>

<tr>
<th>ID</th>
<th>Property</th>
<th>Price</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['property_name']; ?></td>

<td>₱<?php echo number_format($row['price'],2); ?></td>

<td><?php echo $row['type']; ?></td>

<td>

<span class="status
<?php echo strtolower($row['status']); ?>">

<?php echo $row['status']; ?>

</span>

</td>

<td>

<a class="edit"
href="?edit=<?php echo $row['id']; ?>">
Edit
</a>

<a class="del"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete property?')">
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