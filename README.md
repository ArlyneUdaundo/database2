# Market Price Monitoring System (PHP + MongoDB)

## Requirements
- PHP 8+
- Composer
- MongoDB server (local or remote)
- Web server (Apache/Nginx) or XAMPP

## Setup
1. Place project folder in your webroot.
2. Run `composer install` to install mongodb driver library (requires ext=mongodb).
3. Ensure PHP has mongodb extension. For Windows with XAMPP: enable `php_mongodb.dll` or install via PECL.
4. Start MongoDB server.
5. Navigate to `http://localhost/market-price-system/public/`.

## Notes
- Edit `app/core/Database.php` to change connection URI or database name.
- Use the Admin -> Add Product to populate sample data.
