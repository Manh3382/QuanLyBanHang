<?php
// public/order_view.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

$db = Database::getInstance()->pdo();

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) redirect('orders.php');

$stmt = $db->prepare('SELECT o.*, c.name AS customer FROM orders o JOIN customers c ON o.customer_id=c.id WHERE o.id=?');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) redirect('orders.php');

$items = $db->prepare('SELECT i.*, p.name FROM order_items i JOIN products p ON i.product_id=p.id WHERE i.order_id=?');
$items->execute([$id]);
$items = $items->fetchAll();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $st = $_POST['status'];
    if (in_array($st, ['processing','completed','cancelled'], true)) {
        $u = $db->prepare('UPDATE orders SET status=? WHERE id=?');
        $u->execute([$st, $id]);
        redirect('order_view.php?id=' . $id);
    }
}

layout_header('Order #' . $id);
?>
<h2>Order #<?php echo h($order['id']); ?></h2>
<p><strong>Date:</strong> <?php echo h($order['order_date']); ?> · 
<strong>Customer:</strong> <?php echo h($order['customer']); ?> · 
<strong>Total:</strong> $<?php echo money($order['total']); ?></p>

<form method="post">
  <label>Status
    <select name="status" onchange="this.form.submit()">
      <?php foreach (['processing','completed','cancelled'] as $s): ?>
        <option value="<?php echo $s; ?>" <?php echo $order['status']===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option>
      <?php endforeach; ?>
    </select>
  </label>
</form>

<table role="grid">
  <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Line Total</th></tr></thead>
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?php echo h($it['name']); ?></td>
        <td><?php echo h($it['quantity']); ?></td>
        <td>$<?php echo money($it['price']); ?></td>
        <td>$<?php echo money($it['quantity'] * $it['price']); ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php layout_footer(); ?>
