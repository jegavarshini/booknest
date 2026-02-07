<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';
$view = $_GET['view'] ?? 'grid'; 
$q = trim($_GET['q'] ?? '');

if ($q) {
    $stmt = $pdo->prepare("
        SELECT b.*, u.name AS uploader
        FROM books b
        JOIN users u ON u.id = b.user_id
        WHERE b.title LIKE ? OR u.name LIKE ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute(["%$q%", "%$q%"]);
    $books = $stmt->fetchAll();
} else {
    $books = get_books(100);

}

?>
<!doctype html><html><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BOOK NEST </title>
<link rel="stylesheet" href="css/styles.css"></head><body>
<div class="container">
  <div class="header">
  <a class="logo brand-btn" href="index.php">BOOK NEST</a>

    <div class="nav">
      <?php if(is_logged_in()): $u=current_user(); ?>
        <span class="small">Hello, <?=htmlspecialchars($u['name'])?></span>
        <a class="btn" href="dashboard.php">Dashboard</a>
        <?php if($u['role']==='admin'): ?><a class="btn" href="admin.php">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php" class="btn">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <form method="GET" class="search-bar">
  <input type="text" name="q" placeholder="Search books..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  <button class="primary">Search</button>
</form>

<div style="margin-bottom:20px;">
  <a href="index.php?view=grid<?= $q ? '&q='.urlencode($q) : '' ?>" class="btn">Grid View</a>
  <a href="index.php?view=list<?= $q ? '&q='.urlencode($q) : '' ?>" class="btn">Book List</a>
</div>
<?php if ($view === 'grid'): ?>
  <h2>Latest Books</h2>
  <div class="grid">
    <?php foreach($books as $b): ?>
      <div class="card">
        <div class="book-title"><?=htmlspecialchars($b['title'])?></div>
        <div class="small">By <?=htmlspecialchars($b['author']?:'Unknown')?> • Uploaded by <?=htmlspecialchars($b['uploader'])?></div>
        <p class="small"><?=htmlspecialchars($b['category']?:'Uncategorized')?> • <?=htmlspecialchars($b['created_at'])?></p>
        <div style="margin-top:10px;">
          <a href="view.php?id=<?= $b['id'] ?>" class="primary">Open Reader</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($view === 'list'): ?>
    <h2 class="page-title">Book List</h2>

    <div class="card table-box">

    <table class="admin-table">
      <thead>
        <tr>
          <th>S.No</th>
          <th>Book Name</th>
          <th>Author</th>
          <th>Uploaded By</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        <?php $i = 1; foreach ($books as $b): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['author'] ?: 'Unknown') ?></td>
            <td><?= htmlspecialchars($b['uploader']) ?></td>
            <td>
            <a href="view.php?id=<?= $b['id'] ?>" class="primary">Open</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</div>
</body></html>