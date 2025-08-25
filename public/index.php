<?php
// public/index.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

layout_header('Dashboard');

$db = Database::getInstance()->pdo();

$totalProducts = $db->query('SELECT COUNT(*) AS c FROM products')->fetch()['c'] ?? 0;
$totalCustomers = $db->query('SELECT COUNT(*) AS c FROM customers')->fetch()['c'] ?? 0;
$totalOrders = $db->query('SELECT COUNT(*) AS c FROM orders')->fetch()['c'] ?? 0;
$revenue = $db->query('SELECT IFNULL(SUM(total),0) AS s FROM orders WHERE status <> "cancelled"')->fetch()['s'] ?? 0;

?>
<h2>Dashboard</h2>
<div class="grid">
  <article><h3>Products</h3><p><?php echo h($totalProducts); ?></p><footer><a href="products.php">Manage</a></footer></article>
  <article><h3>Customers</h3><p><?php echo h($totalCustomers); ?></p><footer><a href="customers.php">Manage</a></footer></article>
  <article><h3>Orders</h3><p><?php echo h($totalOrders); ?></p><footer><a href="orders.php">Manage</a></footer></article>
  <article><h3>Revenue</h3><p>$<?php echo money($revenue); ?></p><footer><a href="reports.php">View reports</a></footer></article>
</div>
<?php layout_footer(); ?>
