<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management</title>

<style>
body{
    font-family:Arial;
    background:#f3f4f6;
    padding:20px;
}

.container{
    max-width:900px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

th{
    background:#2563eb;
    color:white;
}

a{
    text-decoration:none;
    padding:6px 10px;
    border-radius:5px;
    color:white;
}

.edit{background:#10b981;}
.delete{background:#ef4444;}
.add{background:#2563eb; display:inline-block; margin-bottom:10px;}
</style>
</head>

<body>

<div class="container">

<h2>User Management</h2>

<a class="add" href="add_user.php">+ Add User</a>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td>
<a class="edit" href="edit_user.php?id=<?= $row['id'] ?>">Edit</a>
<a class="delete" href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>