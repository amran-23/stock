<?php include "../config/db.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $supplier = $_POST['supplier'];

    $conn->query("INSERT INTO Product (name, price, supplier_id) 
                  VALUES ('$name','$price','$supplier')");

    echo "<div class='success'>Product added successfully</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>SmartStock</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="../products/list.php" class="active">Products</a>
    <a href="../suppliers/list.php">Suppliers</a>
    <a href="../stock/stock_entry.php">Stock</a>
    <a href="../sales/sales.php">Sales</a>
</div>

<div class="main">

<div class="form-container">
    <h2>Add Product</h2>

    <form method="POST">

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="Enter product name" required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" placeholder="Enter price" required>
        </div>

        <div class="form-group">
            <label>Supplier</label>
            <select name="supplier">
                <?php
                $suppliers = $conn->query("SELECT * FROM Supplier");
                while($s = $suppliers->fetch_assoc()){
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="submit" class="form-btn">Add Product</button>

    </form>
</div>

</div>

</body>
</html>