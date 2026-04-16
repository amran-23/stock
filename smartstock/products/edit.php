<?php include "../config/db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM Product WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $supplier = $_POST['supplier'];

    $conn->query("UPDATE Product 
                  SET name='$name', price='$price', supplier_id='$supplier' 
                  WHERE id=$id");

    echo "<div class='success'>Product updated successfully</div>";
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
    <h2>Edit Product</h2>

    <form method="POST">

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="<?= $data['name'] ?>" required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" value="<?= $data['price'] ?>" required>
        </div>

        <div class="form-group">
            <label>Supplier</label>
            <select name="supplier">
                <?php
                $suppliers = $conn->query("SELECT * FROM Supplier");
                while($s = $suppliers->fetch_assoc()){
                    $selected = ($s['id'] == $data['supplier_id']) ? "selected" : "";
                    echo "<option value='{$s['id']}' $selected>{$s['name']}</option>";
                }
                ?>
            </select>
        </div>

        <button name="update" class="form-btn">Update Product</button>

    </form>
</div>

</div>
</body>
</html>