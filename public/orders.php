<?php
// public/orders.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

$db = Database::getInstance()->pdo();

// Handle create order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $customer_id = $_POST['customer_id'] ?? '';
    $items = $_POST['items'] ?? []; // [ ['product_id'=>, 'quantity'=> ], ... ]

    if (!ctype_digit((string)$customer_id)) {
        $error = 'Invalid customer';
    } else {
        try {
            $db->beginTransaction();

            $stmt = $db->prepare('INSERT INTO orders(customer_id, status, total) VALUES(?, "processing", 0)');
            $stmt->execute([$customer_id]);
            $order_id = $db->lastInsertId();

            $total = 0;
            foreach ($items as $it) {
                $pid = $it['product_id'] ?? '';
                $qty = $it['quantity'] ?? '';
                if (!ctype_digit((string)$pid) || !ctype_digit((string)$qty) || (int)$qty <= 0) continue;

                $p = $db->prepare('SELECT price, stock FROM products WHERE id=?');
                $p->execute([$pid]);
                $prod = $p->fetch();
                if (!$prod) continue;

                $price = $prod['price'];
                $qty = (int)$qty;

                if ($prod['stock'] < $qty) { throw new Exception('Insufficient stock for product ID ' . $pid); }

                $line = $db->prepare('INSERT INTO order_items(order_id, product_id, quantity, price) VALUES(?,?,?,?)');
                $line->execute([$order_id, $pid, $qty, $price]);

                // decrement stock
                $upd = $db->prepare('UPDATE products SET stock = stock - ? WHERE id=?');
                $upd->execute([$qty, $pid]);

                $total += $qty * $price;
            }

            // finalize order total
            $u = $db->prepare('UPDATE orders SET total=? WHERE id=?');
            $u->execute([$total, $order_id]);

            $db->commit();
            redirect('order_view.php?id=' . $order_id);
        } catch (Exception $e) {
            $db->rollBack();
            $error = 'Failed to create order: ' . $e->getMessage();
        }
    }
}

layout_header('Orders');

$customers = $db->query('SELECT id, name FROM customers ORDER BY name')->fetchAll();
$products = $db->query('SELECT id, name, price, stock FROM products ORDER BY name')->fetchAll();

$orders = $db->query('SELECT o.id, o.order_date, o.status, o.total, c.name AS customer 
                      FROM orders o JOIN customers c ON o.customer_id=c.id 
                      ORDER BY o.order_date DESC LIMIT 50')->fetchAll();
?>
<h2>Orders</h2>

<article>
  <h3>Create Order</h3>
  <?php if (!empty($error)): ?><div class="error"><?php echo h($error); ?></div><?php endif; ?>
  <form method="post" id="orderForm">
    <input type="hidden" name="action" value="create">
    <label>Customer
      <select name="customer_id" required>
        <option value="">-- Choose customer --</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?php echo h($c['id']); ?>"><?php echo h($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <div id="items"></div>
    <button type="button" onclick="addItem()">Add Item</button>
    <button type="submit">Create Order</button>
  </form>
  <script>
    function addItem() {
      const products = <?php echo json_encode($products); ?>;
      const idx = document.querySelectorAll('#items .row').length;
      const row = document.createElement('div');
      row.className = 'row';
      row.innerHTML = `
        <label>Product
          <select name="items[${idx}][product_id]" required>
            <option value="">-- Choose --</option>
            ${products.map(p => `<option value="${p.id}">${p.name} ($${p.price}, stock ${p.stock})</option>`).join('')}
          </select>
        </label>
        <label>Quantity
          <input type="number" name="items[${idx}][quantity]" min="1" step="1" required>
        </label>
      `;
      document.getElementById('items').appendChild(row);
    }
  </script>
</article>

<article>
  <h3>Recent Orders</h3>
  <table role="grid">
    <thead><tr><th>ID</th><th>Date</th><th>Customer</th><th>Status</th><th>Total</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?php echo h($o['id']); ?></td>
          <td><?php echo h($o['order_date']); ?></td>
          <td><?php echo h($o['customer']); ?></td>
          <td><?php echo h($o['status']); ?></td>
          <td>$<?php echo money($o['total']); ?></td>
          <td><a href="order_view.php?id=<?php echo h($o['id']); ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</article>

<?php layout_footer(); ?>
