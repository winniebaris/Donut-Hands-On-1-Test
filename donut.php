<!---
    Name: Baris, Winnie Anthonette D.
    Section: WD-201
    Date: DEC. 04, 2025
 --->


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Donut Shop</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>

<body>
    <header>
        <h1 class="mainheader"><a href="donut.php">Donut Shop </a></h1>
        <nav class="navbar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="donut.php">Donut</a></li>
        </ul>
        </nav>
    </header>


<?php
$donut_stock = [
    "Chocolate" => ["price" => 35.00, "stock" => 35],
    "Vanilla Beam" => ["price" => 40.00, "stock" => 40],
    "Cinnamon Sugar" => ["price" => 45.00, "stock" => 45],
    "Toasted Almond"=> ["price" => 55.00, "stock" => 55],
    "Salted Caramel" => ["price" => 40.00, "stock" => 40],
    "Caramel Bacon" => ["price" => 35.00, "stock" => 35],
    "Coconut Cake" => ["price" => 45.00, "stock" => 45],
    "Buttermilk Bar" => ["price" => 55.00, "stock" => 55]
];

$tax_rate = 12;


function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $quantity): float {
    return $price * $quantity;
}

function get_tax_due(float $price, int $quantity, int $tax_percent = 0): float {
$total = $price * $quantity;
    return $total * ($tax_percent / 100);
}
?>

<table class="price-table">
    <tr>
        <th>Product Name</th>
        <th>price</th>

    </tr>

<?php foreach ($donut_stock as $product => $data): ?>
    <tr>
        <td><?= htmlspecialchars($product) ?></td>
        <td>₱<?= $data["stock"] ?></td>
    </tr>

<?php endforeach; ?>
</table>

<footer>
<p>&copy; <?= date("Y") ?> Donut All Rights Reserved.</p>
</footer>


</body>
</html>
