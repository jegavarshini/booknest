<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';

if (empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$book = get_book((int)$_GET['id']);
if (!$book) {
    echo 'Book not found';
    exit;
}

$filepath = UPLOAD_DIR . '/' . $book['filename'];
if (!file_exists($filepath)) {
    echo 'File missing';
    exit;
}

/* 📱 Mobile detection */
$isMobile = preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $_SERVER['HTTP_USER_AGENT']);

/* 📱 MOBILE → Direct download + open */
if ($isMobile) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . basename($filepath) . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($book['title']) ?></title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="container">
  <a class="logo" href="index.php">BOOK NEST</a>

  <h3><?= htmlspecialchars($book['title']) ?></h3>
  <p class="small">
    By <?= htmlspecialchars($book['author'] ?: 'Unknown') ?> • Uploaded by <?= htmlspecialchars($book['uploader']) ?>
  </p>

  <!-- 💻 DESKTOP PDF VIEW -->
  <iframe 
    src="uploads/<?= rawurlencode($book['filename']) ?>" 
    style="width:100%; height:80vh; border:1px solid #ccc;">
  </iframe>

  <p style="margin-top:10px;">
    <a href="uploads/<?= rawurlencode($book['filename']) ?>" download class="btn">
      Download PDF
    </a>
  </p>
</div>

</body>
</html>
