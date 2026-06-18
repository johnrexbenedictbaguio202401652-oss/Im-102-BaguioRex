<?php
require_once 'config.php';

$id = (int)$_GET['id'];

$product = $conn->query("
SELECT p.*, c.name AS category, s.name AS supplier
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN suppliers s ON p.supplier_id = s.id
WHERE p.id = $id
")->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $conn->query("DELETE FROM products WHERE id=$id");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
</head>
<body>

<h2>Confirm Delete</h2>

<p><b>Product:</b> <?= htmlspecialchars($product['name']) ?></p>
<p><b>Category:</b> <?= htmlspecialchars($product['category']) ?></p>
<p><b>Supplier:</b> <?= htmlspecialchars($product['supplier']) ?></p>
<p><b>Price:</b> <?= $product['price'] ?></p>
<p><b>Stock:</b> <?= $product['stock'] ?></p>

<form method="POST">
    <button type="submit" style="background:red;color:white;">
        Yes, Delete
    </button>

    <a href="index.php">Cancel</a>
</form>

</body>
</html>