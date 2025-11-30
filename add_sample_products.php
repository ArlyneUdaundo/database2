<?php
require 'vendor/autoload.php';

$db = new App\Core\Database();
$products = $db->products();

$sampleProducts = [
    [
        'name' => 'Premium White Rice',
        'category' => 'Grains',
        'unit' => 'kg',
        'price' => 55.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Brown Rice',
        'category' => 'Grains',
        'unit' => 'kg',
        'price' => 65.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Fresh Tomatoes',
        'category' => 'Vegetables',
        'unit' => 'kg',
        'price' => 45.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Red Onions',
        'category' => 'Vegetables',
        'unit' => 'kg',
        'price' => 35.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Garlic',
        'category' => 'Vegetables',
        'unit' => 'kg',
        'price' => 120.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Calamansi',
        'category' => 'Fruits',
        'unit' => 'kg',
        'price' => 80.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Bananas',
        'category' => 'Fruits',
        'unit' => 'kg',
        'price' => 40.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Fresh Milk',
        'category' => 'Dairy',
        'unit' => 'liter',
        'price' => 85.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Eggs',
        'category' => 'Poultry',
        'unit' => 'dozen',
        'price' => 180.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Chicken Breast',
        'category' => 'Meat',
        'unit' => 'kg',
        'price' => 220.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Pork Belly',
        'category' => 'Meat',
        'unit' => 'kg',
        'price' => 280.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ],
    [
        'name' => 'Tilapia',
        'category' => 'Seafood',
        'unit' => 'kg',
        'price' => 160.00,
        'updated_at' => new MongoDB\BSON\UTCDateTime()
    ]
];

$insertedCount = 0;
foreach ($sampleProducts as $product) {
    try {
        $result = $products->insertOne($product);
        $insertedCount++;
        echo "✓ Added: {$product['name']} (₱{$product['price']})\n";
    } catch (Exception $e) {
        echo "✗ Failed to add {$product['name']}: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Successfully added {$insertedCount} sample products to the database!\n";
echo "📊 Total products in database: " . $products->countDocuments() . "\n";
?>
