<?php
include 'auth.php';
include 'db.php';

/* EDIT MODE */
$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];

    $editData = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM payments WHERE id='$id'")
    );
}

/* SAVE OR UPDATE PAYMENT */
if (isset($_POST['save'])) {

    $id = $_POST['id'] ?? null;
    $client = $_POST['client'];
    $property = $_POST['property_name'];
    $total = floatval($_POST['total_price']);
    $paid = floatval($_POST['paid_amount']);

    $balance = $total - $paid;
    if ($balance < 0) $balance = 0;

    $status = ($balance <= 0) ? "Paid" : "Balance";

    if (!empty($id)) {
        // UPDATE
        mysqli_query($conn, "
            UPDATE payments SET
            client='$client',
            property_name='$property',
            total_price='$total',
            paid_amount='$paid',
            balance='$balance',
            status='$status'
            WHERE id='$id'
        ");
    } else {
        // INSERT
        mysqli_query($conn, "
            INSERT INTO payments(
                client,
                property_name,
                total_price,
                paid_amount,
                balance,
                status
            ) VALUES (
                '$client',
                '$property',
                '$total',
                '$paid',
                '$balance',
                '$status'
            )
        ");
    }
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM payments WHERE id='$id'");
}

/* SEARCH */
if (isset($_POST['search'])) {

    $txt = $_POST['searchtxt'];

    $res = mysqli_query($conn, "
        SELECT * FROM payments
        WHERE client LIKE '%$txt%'
        OR property_name LIKE '%$txt%'
        OR status LIKE '%$txt%'
    ");
} else {
    $res = mysqli_query($conn, "SELECT * FROM payments");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments</title>

<style>
body{font-family:Segoe UI;background:#f3f4f6;padding:25px;}
.container{max-width:1200px;margin:auto;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;box-shadow:0 4px 10px rgba(0,0,0,.08);}
.top{display:flex;justify-content:space-between;align-items:center;}
a{color:white;text-decoration:none}
.btn{padding:10px 14px;border-radius:8px;display:inline-block}
.blue{background:#2563eb}
.red{background:#dc2626}
.green{background:#16a34a}
.orange{background:#d97706}

input{width:100%;padding:10px;margin:6px 0;border-radius:8px;border:1px solid #ccc}

table{width:100%;border-collapse:collapse}
th{background:#1e3a8a;color:#fff;padding:12px}
td{padding:12px;border-bottom:1px solid #ddd}

.status{padding:5px 10px;border-radius:20px;color:#fff;font-size:12px}
.paid{background:#16a34a}
.balance{background:#d97706}
</style>
</head>

<body>

<div class="container">

<div class="card top">
<h2>Payment Management</h2>
<a class="btn blue" href="dashboard.php">Dashboard</a>
</div>

<!-- FORM -->
<div class="card">

<form method="POST">

<input type="hidden" name="id"
value="<?php echo $editData['id'] ?? ''; ?>">

<input type="text" name="client" placeholder="Client Name"
value="<?php echo $editData['client'] ?? ''; ?>" required>

<input type="text" name="property_name" placeholder="Property Name"
value="<?php echo $editData['property_name'] ?? ''; ?>" required>

<input type="number" step="0.01" name="total_price"
placeholder="Total Price"
value="<?php echo $editData['total_price'] ?? ''; ?>" required>

<input type="number" step="0.01" name="paid_amount"
placeholder="Paid Amount"
value="<?php echo $editData['paid_amount'] ?? ''; ?>" required>

<button class="btn blue" name="save">
<?php echo $editMode ? "Update Payment" : "Save Payment"; ?>
</button>

</form>

</div>

<!-- SEARCH -->
<div class="card">
<form method="POST">
<input type="text" name="searchtxt" placeholder="Search client or property">
<button class="btn green" name="search">Search</button>
</form>
</div>

<!-- TABLE -->
<div class="card">

<table>
<tr>
<th>ID</th>
<th>Client</th>
<th>Property</th>
<th>Total</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['client']; ?></td>
<td><?php echo $row['property_name']; ?></td>
<td>₱<?php echo number_format($row['total_price'],2); ?></td>
<td>₱<?php echo number_format($row['paid_amount'],2); ?></td>
<td>₱<?php echo number_format($row['balance'],2); ?></td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td>
<a class="btn orange" href="?edit=<?php echo $row['id']; ?>">Update</a>
<a class="btn red" href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete payment?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>