<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
$u = current_user();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM books WHERE user_id = ?');
$stmt->execute([$u['id']]);
$mycount = $stmt->fetchColumn();
$recent = $pdo->prepare('SELECT * FROM books WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$recent->execute([$u['id']]);
$recent_books = $recent->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title><link rel="stylesheet" href="css/styles.css"></head><body>
<div class="container">
  <div class="header">
    <a class="logo" href="index.php">BOOK NEST</a>
    <div class="nav">
      <span class="small">Hello, <?=htmlspecialchars($u['name'])?></span>
      <a href="upload.php" class="btn">Upload</a>
      <?php if($u['role']==='admin'): ?><a href="admin.php" class="btn">Admin</a><?php endif; ?>
      <a href="logout.php">Logout</a>
    </div>
  </div>
  <h3>Your Dashboard</h3>
  <div class="card">
    <p class="small">Books uploaded: <?= (int)$mycount ?></p>
    <h4>Recent uploads</h4>
    <?php if($recent_books): foreach($recent_books as $b): ?>
      <div class="card" style="margin-bottom:8px;">
        <strong><?=htmlspecialchars($b['title'])?></strong><br>
        <span class="small"><?=htmlspecialchars($b['created_at'])?></span>
      </div>
    <?php endforeach; else: ?>
      <p>No uploads yet.</p>
    <?php endif; ?>
  </div>
</div>
</body></html>