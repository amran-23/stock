<?php
$conn = new mysqli("localhost", "root", "", "StockDB");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>