<?php include "../config/db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM Supplier WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    $conn->query("UPDATE Supplier SET name='$name', contact='$contact' WHERE id=$id");
    echo "<div class='success'>Supplier updated</div>";
}
?>

<div class="form-container">
<h2>Edit Supplier</h2>

<form method="POST">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" value="<?= $data['name'] ?>">
</div>

<div class="form-group">
<label>Contact</label>
<input type="text" name="contact" value="<?= $data['contact'] ?>">
</div>

<button name="update" class="form-btn">Update</button>

</form>
</div>