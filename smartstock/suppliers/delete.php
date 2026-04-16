<?php
include "../config/db.php";
$id = $_GET['id'];

$conn->query("DELETE FROM Supplier WHERE id=$id");
header("Location: list.php");
?>