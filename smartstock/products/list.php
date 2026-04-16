<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SmartStock</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="../products/list.php" class="active">Products</a>
    <a href="../suppliers/list.php">Suppliers</a>
    <a href="../stock/stock_entry.php">Stock</a>
    <a href="../sales/sales.php">Sales</a>
</div>

<div class="main">

<div class="header">
    <h2>Products</h2>
    <a href="add.php" class="btn-add">+ Add Product</a>
</div>

<table class="styled-table">
<thead>
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Supplier</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
<?php
$result = $conn->query("
SELECT Product.*, Supplier.name as supplier 
FROM Product 
JOIN Supplier ON Supplier.id = Product.supplier_id
");

while($row = $result->fetch_assoc()){
?>
<tr>
<td data-label="Name"><?= $row['name'] ?></td>
<td data-label="Price"><?= $row['price'] ?></td>
<td data-label="Supplier"><?= $row['supplier'] ?></td>
<td data-label="Actions">
    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
       onclick="return confirm('Delete product?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>