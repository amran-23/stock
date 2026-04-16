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
    <a href="../stock/stock_entry.php" class="active">Stock</a>
    <a href="../sales/sales.php">Sales</a>
</div>

<div class="main">

<h2>Stock Entry</h2>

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

<button name="add" class="form-btn">Add Stock</button>
</form>
</div>

<?php
if(isset($_POST['add'])){
    $conn->query("INSERT INTO StockEntry (product_id, quantity, date) 
    VALUES ('{$_POST['product_id']}','{$_POST['quantity']}','{$_POST['date']}')");
}
?>

<h3>Stock Records</h3>

<table class="styled-table">
<tr>
    <th>Product</th>
    <th>Quantity</th>
    <th>Date</th>
</tr>

<?php
$result = $conn->query("
SELECT StockEntry.*, Product.name 
FROM StockEntry 
JOIN Product ON Product.id = StockEntry.product_id
");

while($row = $result->fetch_assoc()){
?>
<tr>
<td data-label="Product"><?= $row['name'] ?></td>
<td data-label="Quantity"><?= $row['quantity'] ?></td>
<td data-label="Date"><?= $row['date'] ?></td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>