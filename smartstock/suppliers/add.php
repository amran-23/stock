<?php include "../config/db.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    $conn->query("INSERT INTO Supplier (name, contact) VALUES ('$name','$contact')");
    echo "<div class='success'>Supplier added successfully</div>";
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
    <a href="../products/list.php">Products</a>
    <a href="../suppliers/list.php" class="active">Suppliers</a>
    <a href="../stock/stock_entry.php">Stock</a>
    <a href="../sales/sales.php">Sales</a>
</div>

<div class="main">

<div class="form-container">
    <h2>Add Supplier</h2>

    <form method="POST">

        <div class="form-group">
            <label>Supplier Name</label>
            <input type="text" name="name" placeholder="Enter supplier name" required>
        </div>

        <div class="form-group">
            <label>Contact</label>
            <input type="text" name="contact" placeholder="Enter contact" required>
        </div>

        <button name="submit" class="form-btn">Add Supplier</button>

    </form>
</div>

</div>
</body>
</html>