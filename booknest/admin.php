<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';
if (!is_admin()) { header('Location: index.php'); exit; }
// Admin stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();


$action = $_GET['action'] ?? '';
$view = $_GET['view'] ?? 'users'; // default view

if ($action === 'delete' && !empty($_GET['id'])) {
    delete_book((int)$_GET['id']);
    header('Location: admin.php'); exit;
}
$users = $pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();
$books = $pdo->query('SELECT b.*, u.name as uploader FROM books b JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin</title><link rel="stylesheet" href="css/styles.css"></head><body>
<div class="container">
<h3>Admin Panel</h3>
<a class="logo" href="index.php">BOOK NEST</a>
<div class="grid section" style="margin: 20px 0;">
  <div class="card" style="text-align:center;">
    <h2><?= $totalUsers ?></h2>
    <p class="small">Total Users</p>
  </div>

  <div class="card" style="text-align:center;">
    <h2><?= $totalBooks ?></h2>
    <p class="small">Total Books</p>
  </div>
</div>

  
<div class="section">

  <a href="admin.php?view=users" class="btn">Users</a>
  <a href="admin.php?view=books" class="btn">Books</a>
</div>

<?php if ($view === 'users'): ?>
<h4>Users</h4>

<div class="card">
<table class="admin-table">
<thead>
<tr>
  <th>S.No</th>
  <th>User Type</th>
  <th>Email</th>
  <th>User Name</th>
</tr>
</thead>

<tbody>
<?php $i=1; foreach($users as $u): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($u['role']) ?></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td><?= htmlspecialchars($u['name']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

<?php if ($view === 'books'): ?>
<h4>Books</h4>

<div class="card">
<table class="admin-table">
<thead>
<tr>
  <th>S.No</th>
  <th>Book Name</th>
  <th>Uploaded By</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php $i=1; foreach($books as $b): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($b['title']) ?></td>
  <td><?= htmlspecialchars($b['uploader']) ?></td>
  <td>
    <a href="admin.php?action=delete&id=<?= $b['id'] ?>"
       onclick="return confirm('Delete this book?')"
       class="delete-btn">
       Delete
    </a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</div>
</body></html>