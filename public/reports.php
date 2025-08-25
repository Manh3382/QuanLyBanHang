<?php
// public/reports.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

$db = Database::getInstance()->pdo();

$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

$revenueStmt = $db->prepare('SELECT DATE(order_date) d, SUM(total) s
                             FROM orders
                             WHERE status <> "cancelled" AND DATE(order_date) BETWEEN ? AND ?
                             GROUP BY DATE(order_date) ORDER BY d');
$revenueStmt->execute([$start, $end]);
$revenue = $revenueStmt->fetchAll();

$topStmt = $db->prepare('SELECT p.name, SUM(i.quantity) qty, SUM(i.quantity * i.price) amt
                         FROM order_items i
                         JOIN orders o ON i.order_id=o.id AND o.status <> "cancelled"
                         JOIN products p ON i.product_id=p.id
                         WHERE DATE(o.order_date) BETWEEN ? AND ?
                         GROUP BY p.id
                         ORDER BY amt DESC LIMIT 10');
$topStmt->execute([$start, $end]);
$top = $topStmt->fetchAll();

layout_header('Reports');
?>
<h2>Reports</h2>
<form method="get" class="grid">
  <label>Start date <input type="date" name="start" value="<?php echo h($start); ?>"></label>
  <label>End date <input type="date" name="end" value="<?php echo h($end); ?>"></label>
  <button type="submit">Apply</button>
</form>

<article>
  <h3>Revenue by Day</h3>
  <table role="grid">
    <thead><tr><th>Date</th><th>Revenue</th></tr></thead>
    <tbody>
      <?php foreach ($revenue as $r): ?>
        <tr><td><?php echo h($r['d']); ?></td><td>$<?php echo money($r['s']); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</article>

<article>
  <h3>Top Products</h3>
  <table role="grid">
    <thead><tr><th>Product</th><th>Quantity</th><th>Amount</th></tr></thead>
    <tbody>
      <?php foreach ($top as $t): ?>
        <tr><td><?php echo h($t['name']); ?></td><td><?php echo h($t['qty']); ?></td><td>$<?php echo money($t['amt']); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</article>

<?php layout_footer(); ?>
