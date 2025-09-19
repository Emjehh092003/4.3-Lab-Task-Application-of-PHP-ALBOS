<?php
session_start();
echo "<h2>Your Cart</h2>";
foreach ($_SESSION['cart'] ?? [] as $item) {
    echo "<p>{$item['name']} - \${$item['price']}</p>";
}
