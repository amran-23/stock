<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">

    <h2>SmartStock</h2>

    <a href="../dashboard.php">Dashboard</a>
    <a href="../products/list.php">Products</a>
    <a href="../suppliers/list.php">Suppliers</a>

    <!-- TRANSACTIONS SECTION -->
    <p class="menu-title">Transactions</p>

    <a href="../stock/stock_entry.php">📦 Stock Entry</a>
    <a href="../sales/sales.php">💰 Sales</a>

    <a href="../auth/logout.php">Logout</a>

</div>
<div class="main">

<h2>Sales</h2>

<div class="form-container">
<form method="POST">

<div class="form-group">
<label>Product</label>
<select name="product_id">
<?php
$products = $conn->query("SELECT * FROM Product");
while($p = $products->fetch_assoc()){
    echo "<option value='{$p['id']}'>{$p['name']}</option>";
}
?>
</select>
</div>

<div class="form-group">
<label>Quantity</label>
<input type="number" name="quantity" required>
</div>

<div class="form-group">
<label>Date</label>
<input type="date" name="date" required>
</div>

<button name="sell" class="form-btn">Record Sale</button>
</form>
</div>

<?php
$totalRevenue = 0;

if(isset($_POST['sell'])){
    $conn->query("INSERT INTO Sale (product_id, quantity, date) 
    VALUES ('{$_POST['product_id']}','{$_POST['quantity']}','{$_POST['date']}')");
}
?>

<h3>Sales Records</h3>

<table class="styled-table">
<tr>
    <th>Product</th>
    <th>Quantity</th>
    <th>Date</th>
    <th>Total</th>
</tr>

<?php
$result = $conn->query("
SELECT Sale.*, Product.name, Product.price 
FROM Sale 
JOIN Product ON Product.id = Sale.product_id
");

while($row = $result->fetch_assoc()){
    $total = $row['quantity'] * $row['price'];
    $totalRevenue += $total;
?>
<tr>
<td data-label="Product"><?= $row['name'] ?></td>
<td data-label="Quantity"><?= $row['quantity'] ?></td>
<td data-label="Date"><?= $row['date'] ?></td>
<td data-label="Total"><?= $total ?></td>
</tr>
<?php } ?>
</table>

<div class="card">
    <h3>Total Revenue: <?= $totalRevenue ?></h3>
</div>

</div>
</body>
</html>