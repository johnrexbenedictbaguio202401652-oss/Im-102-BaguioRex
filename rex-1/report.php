<?php
require_once 'config.php';

$summary = $conn->query("
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_stock,
    SUM(price * stock) AS total_value
FROM products
")->fetch_assoc();

$categoryReport = $conn->query("
SELECT
    c.name AS category,
    COUNT(p.id) AS product_count,
    SUM(p.stock) AS total_stock,
    SUM(p.price * p.stock) AS total_value,
    AVG(p.price) AS avg_price
FROM categories c
LEFT JOIN products p ON p.category_id = c.id
GROUP BY c.id, c.name
ORDER BY total_value DESC
");

$supplierReport = $conn->query("
SELECT
    s.name AS supplier,
    COUNT(p.id) AS product_count,
    SUM(p.stock) AS total_stock,
    SUM(p.price * p.stock) AS total_value
FROM suppliers s
LEFT JOIN products p ON p.supplier_id = s.id
GROUP BY s.id, s.name
ORDER BY total_value DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .card {
            display: inline-block;
            background: #333;
            color: white;
            padding: 15px;
            margin: 10px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        th {
            background: #222;
            color: white;
        }

        h1, h2 {
            margin-top: 20px;
        }

        a {
            display: inline-block;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<h1>Reports Dashboard</h1>

<a href="index.php">← Back to Products</a>

<h2>Summary</h2>

<div class="card">
    Total Products<br>
    <?= $summary['total_products'] ?? 0 ?>
</div>

<div class="card">
    Total Stock<br>
    <?= $summary['total_stock'] ?? 0 ?>
</div>

<div class="card">
    Total Value<br>
    ₱<?= number_format($summary['total_value'] ?? 0, 2) ?>
</div>

<h2>Category Report</h2>

<table>
<tr>
    <th>Category</th>
    <th>Products</th>
    <th>Total Stock</th>
    <th>Total Value</th>
    <th>Average Price</th>
</tr>

<?php while($row = $categoryReport->fetch_assoc()): ?>
<tr>
    <td><?= $row['category'] ?></td>
    <td><?= $row['product_count'] ?></td>
    <td><?= $row['total_stock'] ?></td>
    <td>₱<?= number_format($row['total_value'],2) ?></td>
    <td>₱<?= number_format($row['avg_price'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>

<h2>Supplier Report</h2>

<table>
<tr>
    <th>Supplier</th>
    <th>Products</th>
    <th>Total Stock</th>
    <th>Total Value</th>
</tr>

<?php while($row = $supplierReport->fetch_assoc()): ?>
<tr>
    <td><?= $row['supplier'] ?></td>
    <td><?= $row['product_count'] ?></td>
    <td><?= $row['total_stock'] ?></td>
    <td>₱<?= number_format($row['total_value'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>