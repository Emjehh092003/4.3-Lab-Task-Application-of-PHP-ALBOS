<?php
$products = [
    1 => ['name' => 'Laptop', 'price' => 999],
    2 => ['name' => 'Phone', 'price' => 499]
];

foreach ($products as $id => $product) {
    echo "<p>{$product['name']} - \${$product['price']} <a href='product.php?id=$id'>View</a></p>";
}
