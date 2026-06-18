<?php
require_once 'config.php';

$categories = $conn->query("SELECT id,name FROM categories ORDER BY name");
$suppliers = $conn->query("SELECT id,name FROM suppliers ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];

    if ($name && $description && $price && $stock && $category_id && $supplier_id) {

        $conn->query("
            INSERT INTO products (name, description, price, stock, category_id, supplier_id)
            VALUES ('$name','$description','$price','$stock','$category_id','$supplier_id')
        ");

        header("Location: index.php");
        exit;
    }
}
?>

<h1>Add Product</h1>

<form method="POST">

Name:<br>
<input name="name" required><br><br>

Description:<br>
<textarea name="description" required></textarea><br><br>

Price:<br>
<input type="number" name="price" required><br><br>

Stock:<br>
<input type="number" name="stock" required><br><br>

Category:<br>
<select name="category_id" required>
    <option value="">Select</option>
    <?php while($c=$categories->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
    <?php endwhile; ?>
</select><br><br>

Supplier:<br>
<select name="supplier_id" required>
    <option value="">Select</option>
    <?php while($s=$suppliers->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
    <?php endwhile; ?>
</select><br><br>

<button type="submit">Save</button>

</form>