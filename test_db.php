<?php
require 'vendor/autoload.php';

try {
    $client = new MongoDB\Client('mongodb://127.0.0.1:27017');
    echo 'MongoDB connection successful';
} catch (Exception $e) {
    echo 'MongoDB connection failed: ' . $e->getMessage();
}
?>
