<?php
require_once 'config.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "
SELECT
    p.id,
    p.name AS product,
    p.description,
    p.price,
    p.stock,
    p.created_at,
    c.name AS category,
    s.name AS supplier,
    s.phone
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
WHERE 1=1
";

if (!empty($search)) {
    $searchEsc = $conn->real_escape_string($search);
    $sql .= " AND (p.name LIKE '%$searchEsc%' OR p.description LIKE '%$searchEsc%')";
}

if (!empty($category)) {
    $categoryEsc = $conn->real_escape_string($category);
    $sql .= " AND c.name = '$categoryEsc'";
}

$sql .= " ORDER BY c.name ASC, p.name ASC";

$result = $conn->query($sql);

$categories = $conn->query("SELECT DISTINCT name FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Product Inventory</h1>

<a href="add.php">+ Add Product</a> |
<a href="report.php">View Reports</a>

<br><br>

<form method="GET">
    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">

    <select name="category">
        <option value="">All Categories</option>
        <?php while($c = $categories->fetch_assoc()): ?>
            <option value="<?= $c['name'] ?>" <?= ($category == $c['name']) ? 'selected' : '' ?>>
                <?= $c['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Filter</button>
</form>

<table border="1" width="100%">

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Description</th>
    <th>Category</th>
    <th>Supplier</th>
    <th>Phone</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Created</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr style="<?= ($row['stock'] < 20) ? 'background:#ffdddd;' : '' ?>">

    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['product']) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= htmlspecialchars($row['supplier']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= number_format($row['price'],2) ?></td>
    <td><?= $row['stock'] ?></td>
    <td><?= $row['created_at'] ?></td>

    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this product?')">
           Delete
        </a>
    </td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>