# Simple Sales Management (PHP + MySQL)

A small, production-ready-ish CRUD app to manage products, customers, orders, and reports.

## Tech
- PHP 8+ (PDO)
- MySQL 8+
- No framework; minimal dependencies.

## Setup

1. Create database and tables:
   ```sql
   -- In MySQL
   CREATE DATABASE IF NOT EXISTS sales_mgmt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Then import `database.sql` into the `sales_mgmt` database.

2. Configure DB credentials in `config.php`:
   ```php
   // config.php
   $DB_HOST = '127.0.0.1';
   $DB_NAME = 'sales_mgmt';
   $DB_USER = 'root';
   $DB_PASS = '';
   ```

3. Run with PHP built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```
   Open http://localhost:8000 in your browser.

## Features
- Products: list, create, edit, delete.
- Customers: list, create, edit, delete.
- Orders: create (multiple items), list, view.
- Reports: revenue by date range, top products.
- Basic input validation, PDO prepared statements.
- Simple styling, responsive layout.

## Notes
- This is a teaching/demo project; no authentication. If you need login, add a `users` table and session-based auth.
- CSRF protection is minimal; for production add tokens per form and HTTPS.
