<?php
// public/products.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

$db = Database::getInstance()->pdo();
$errors = [];

// Create / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';

    $errors = validate_required($_POST, ['name','price','stock']);

    if (!is_numeric($price) || $price < 0) $errors['price'] = 'Invalid price';
    if (!ctype_digit((string)$stock) || (int)$stock < 0) $errors['stock'] = 'Invalid stock';

    if (!$errors) {
        if ($id) {
            $stmt = $db->prepare('UPDATE products SET name=?, price=?, stock=? WHERE id=?');
            $stmt->execute([$name, $price, $stock, $id]);
        } else {
            $stmt = $db->prepare('INSERT INTO products(name, price, stock) VALUES(?,?,?)');
            $stmt->execute([$name, $price, $stock]);
        }
        redirect('products.php');
    }
}

// Delete
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $stmt = $db->prepare('DELETE FROM products WHERE id=?');
    $stmt->execute([$_GET['id']]);
    redirect('products.php');
}

// Edit mode
$edit = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $stmt = $db->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$_GET['id']]);
    $edit = $stmt->fetch();
}

layout_header('Products');

$rows = $db->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
?>
<h2>Products</h2>
<article>
  <h3><?php echo $edit ? 'Edit Product' : 'Add Product'; ?></h3>
  <?php if ($errors): ?>
    <div class="error"><?php echo implode('<br>', array_map('h', $errors)); ?></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="id" value="<?php echo h($edit['id'] ?? ''); ?>">
    <label>Name <input name="name" value="<?php echo h($edit['name'] ?? ''); ?>" required></label>
    <label>Price <input name="price" type="number" step="0.01" min="0" value="<?php echo h($edit['price'] ?? ''); ?>" required></label>
    <label>Stock <input name="stock" type="number" step="1" min="0" value="<?php echo h($edit['stock'] ?? ''); ?>" required></label>
    <button type="submit"><?php echo $edit ? 'Update' : 'Create'; ?></button>
    <?php if ($edit): ?><a class="secondary" href="products.php">Cancel</a><?php endif; ?>
  </form>
</article>

<article>
  <h3>Product List</h3>
  <table role="grid">
    <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo h($r['id']); ?></td>
        <td><?php echo h($r['name']); ?></td>
        <td>$<?php echo money($r['price']); ?></td>
        <td><?php echo h($r['stock']); ?></td>
        <td>
          <a href="products.php?action=edit&id=<?php echo h($r['id']); ?>">Edit</a>
          <a class="contrast" href="products.php?action=delete&id=<?php echo h($r['id']); ?>" onclick="return confirm('Delete product?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</article>
<?php layout_footer(); ?>
