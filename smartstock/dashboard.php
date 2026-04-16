<?php
include "config/db.php";

/* PRODUCTS */
$products = [];
$stockIn = [];
$sales = [];

$result = $conn->query("
SELECT 
    p.name,
    IFNULL(SUM(se.quantity),0) AS stock_in,
    IFNULL((SELECT SUM(s.quantity) FROM Sale s WHERE s.product_id = p.id),0) AS total_sales
FROM Product p
LEFT JOIN StockEntry se ON se.product_id = p.id
GROUP BY p.id
");

while($row = $result->fetch_assoc()){
    $products[] = $row['name'];
    $stockIn[] = $row['stock_in'];
    $sales[] = $row['total_sales'];
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sidebar">
    <h2>SmartStock</h2>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="products/list.php">Products</a>
    <a href="suppliers/list.php">Suppliers</a>
    <a href="stock/stock_entry.php">Stock</a>
    <a href="sales/sales.php">Sales</a>
</div>

<div class="main">

<h2>Dashboard Overview</h2>

<!-- CARDS -->
<div class="cards">
    <div class="card">Products: <?= count($products) ?></div>
    <div class="card">Sales Data Loaded</div>
</div>

<!-- BAR CHART -->
<div style="background:white; padding:20px; border-radius:10px; margin-top:20px;">
    <h3>Stock vs Sales</h3>
    <canvas id="myChart"></canvas>
</div>

</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($products) ?>,
        datasets: [
            {
                label: 'Stock In',
                data: <?= json_encode($stockIn) ?>,
                backgroundColor: '#4b2e1e'
            },
            {
                label: 'Sales',
                data: <?= json_encode($sales) ?>,
                backgroundColor: '#6b4226'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});
</script>

</body>
</html>