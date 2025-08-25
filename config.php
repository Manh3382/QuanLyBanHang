<?php
// config.php
// Adjust for your local environment
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'sales_mgmt';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

define('APP_NAME', 'Simple Sales Management');
define('BASE_URL', '/'); // Adjust if hosting in subfolder
