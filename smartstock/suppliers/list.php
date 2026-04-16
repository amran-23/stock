<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Suppliers</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SmartStock</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="../products/list.php">Products</a>
    <a href="../suppliers/list.php" class="active">Suppliers</a>
    <a href="../stock/stock_entry.php">Stock</a>
    <a href="../sales/sales.php">Sales</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">
        <h2>Supplier Management</h2>
        <a href="add.php" class="btn-add">+ Add Supplier</a>
    </div>

    <table class="styled-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM Supplier");

        while($row = $result->fetch_assoc()){
        ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['contact'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
                       onclick="return confirm('Delete this supplier?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>