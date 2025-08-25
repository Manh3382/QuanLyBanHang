<?php
// public/customers.php
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../lib/helpers.php';

$db = Database::getInstance()->pdo();
$errors = [];

// Create / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $errors = validate_required($_POST, ['name']);
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email';

    if (!$errors) {
        if ($id) {
            $stmt = $db->prepare('UPDATE customers SET name=?, email=?, phone=? WHERE id=?');
            $stmt->execute([$name, $email, $phone, $id]);
        } else {
            $stmt = $db->prepare('INSERT INTO customers(name, email, phone) VALUES(?,?,?)');
            $stmt->execute([$name, $email, $phone]);
        }
        redirect('customers.php');
    }
}

// Delete
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    try {
        $stmt = $db->prepare('DELETE FROM customers WHERE id=?');
        $stmt->execute([$_GET['id']]);
    } catch (PDOException $e) {
        // likely FK constraint
    }
    redirect('customers.php');
}

// Edit mode
$edit = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $stmt = $db->prepare('SELECT * FROM customers WHERE id=?');
    $stmt->execute([$_GET['id']]);
    $edit = $stmt->fetch();
}

layout_header('Customers');

$rows = $db->query('SELECT * FROM customers ORDER BY created_at DESC')->fetchAll();
?>
<h2>Customers</h2>
<article>
  <h3><?php echo $edit ? 'Edit Customer' : 'Add Customer'; ?></h3>
  <?php if ($errors): ?>
    <div class="error"><?php echo implode('<br>', array_map('h', $errors)); ?></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="id" value="<?php echo h($edit['id'] ?? ''); ?>">
    <label>Name <input name="name" value="<?php echo h($edit['name'] ?? ''); ?>" required></label>
    <label>Email <input name="email" value="<?php echo h($edit['email'] ?? ''); ?>"></label>
    <label>Phone <input name="phone" value="<?php echo h($edit['phone'] ?? ''); ?>"></label>
    <button type="submit"><?php echo $edit ? 'Update' : 'Create'; ?></button>
    <?php if ($edit): ?><a class="secondary" href="customers.php">Cancel</a><?php endif; ?>
  </form>
</article>

<article>
  <h3>Customer List</h3>
  <table role="grid">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo h($r['id']); ?></td>
        <td><?php echo h($r['name']); ?></td>
        <td><?php echo h($r['email']); ?></td>
        <td><?php echo h($r['phone']); ?></td>
        <td>
          <a href="customers.php?action=edit&id=<?php echo h($r['id']); ?>">Edit</a>
          <a class="contrast" href="customers.php?action=delete&id=<?php echo h($r['id']); ?>" onclick="return confirm('Delete customer?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</article>
<?php layout_footer(); ?>
