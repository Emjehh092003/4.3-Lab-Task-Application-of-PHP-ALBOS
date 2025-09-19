<?php
session_start();
$products = [
    1 => ['name' => 'Laptop', 'price' => 999],
    2 => ['name' => 'Phone', 'price' => 499]
];

$id = $_GET['id'];
$product = $products[$id];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cart'][] = $product;
    header('Location: cart.php');
    exit;
}

echo "<h1>{$product['name']}</h1><p>\${$product['price']}</p>";
?>
<form method="POST">
    <button type="submit">Add to Cart</button>
</form>
