<?php
require 'vendor/autoload.php';

use App\Core\Database;

$db = new Database();
$users = $db->users();

// Check if admin already exists
$existingAdmin = $users->findOne(['role' => 'admin']);
if ($existingAdmin) {
    echo "Admin user already exists.\n";
    exit;
}

// Create admin user
$adminData = [
    'name' => 'Administrator',
    'username' => 'admin',
    'email' => 'admin@marketprice.com',
    'password' => md5('admin123'), // Keep md5 for backward compatibility
    'role' => 'admin',
    'created_at' => new MongoDB\BSON\UTCDateTime()
];

$result = $users->insertOne($adminData);
echo "Admin user created successfully. Username: admin, Password: admin123\n";
?>
