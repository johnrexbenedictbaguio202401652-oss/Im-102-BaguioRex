<?php
require_once 'config.php';

$id = (int)$_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$categories = $conn->query("SELECT id,name FROM categories ORDER BY name");
$suppliers = $conn->query("SELECT id,name FROM suppliers ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];

    $conn->query("
        UPDATE products SET
        name='$name',
        description='$description',
        price='$price',
        stock='$stock',
        category_id='$category_id',
        supplier_id='$supplier_id'
        WHERE id=$id
    ");

    header("Location: index.php");
    exit;
}
?>

<h1>Edit Product</h1>

<form method="POST">

Name:<br>
<input name="name" value="<?= $product['name'] ?>" required><br><br>

Description:<br>
<textarea name="description" required><?= $product['description'] ?></textarea><br><br>

Price:<br>
<input type="number" name="price" value="<?= $product['price'] ?>" required><br><br>

Stock:<br>
<input type="number" name="stock" value="<?= $product['stock'] ?>" required><br><br>

Category:<br>
<select name="category_id">
<?php while($c=$categories->fetch_assoc()): ?>
    <option value="<?= $c['id'] ?>"
    <?= $c['id']==$product['category_id']?'selected':'' ?>>
        <?= $c['name'] ?>
    </option>
<?php endwhile; ?>
</select><br><br>

Supplier:<br>
<select name="supplier_id">
<?php while($s=$suppliers->fetch_assoc()): ?>
    <option value="<?= $s['id'] ?>"
    <?= $s['id']==$product['supplier_id']?'selected':'' ?>>
        <?= $s['name'] ?>
    </option>
<?php endwhile; ?>
</select><br><br>

<button type="submit">Update</button>

</form>