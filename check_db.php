<?php
require 'vendor/autoload.php';

$db = new App\Core\Database();
$products = $db->products();
$count = $products->countDocuments();
echo 'Products in database: ' . $count . PHP_EOL;

$basket = $db->basket();
$basketCount = $basket->countDocuments();
echo 'Basket items in database: ' . $basketCount . PHP_EOL;

// Show sample products
echo PHP_EOL . 'Sample products:' . PHP_EOL;
$cursor = $products->find([], ['limit' => 3]);
foreach ($cursor as $doc) {
    echo '- ' . $doc['name'] . ' (₱' . $doc['price'] . ')' . PHP_EOL;
}

// Show sample basket items
echo PHP_EOL . 'Sample basket items:' . PHP_EOL;
$cursor = $basket->find([], ['limit' => 3]);
foreach ($cursor as $doc) {
    echo '- Product ID: ' . (string)$doc['product_id'] . ', Qty: ' . $doc['quantity'] . ', Total: ₱' . $doc['total'] . PHP_EOL;
}
?>
