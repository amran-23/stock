<?php include "../config/db.php";

$id = $_GET['id'];

if(isset($_POST['confirm'])){
    $conn->query("DELETE FROM Product WHERE id=$id");
    header("Location: list.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="main">
<div class="form-container">

<h2>Confirm Delete</h2>

<p>Are you sure you want to delete this product?</p>

<form method="POST">
    <button name="confirm" class="btn-delete">Yes, Delete</button>
    <a href="list.php" class="btn-add">Cancel</a>
</form>

</div>
</div>