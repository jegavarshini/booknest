<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';
require_login();
$err=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $err='Security token mismatch.'; }
    else {
        if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) { $err='Upload failed.'; }
        else {
            $f = $_FILES['pdf'];
            if ($f['size'] > MAX_FILE_SIZE) $err='File too large.';
            else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $f['tmp_name']);
                if ($mime !== 'application/pdf') $err='Only PDF files allowed.';
                else {
                    $safe = preg_replace('/[^a-zA-Z0-9._-]/','_',basename($f['name']));
                    if (file_exists(UPLOAD_DIR.'/'.$safe)) $safe = time().'_'.$safe;
                    if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR.'/'.$safe)) {
                        $title = trim($_POST['title'] ?? $safe);
                        $author = trim($_POST['author'] ?? '');
                        $category = trim($_POST['category'] ?? '');
                        save_book(current_user()['id'], $title, $author, $category, $safe, $mime, $f['size']);
                        $success = 'Uploaded successfully.';
                    } else $err='Failed to move uploaded file.';
                }
            }
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Book</title><link rel="stylesheet" href="css/styles.css"></head><body>
<div class="container">
  <a class="logo" href="index.php">BOOK NEST</a>
  <h3>Upload PDF  --- You Can Upload Only 15 Books </h3>
  <?php if($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <?php if($success): ?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
    <div class="form-row"><input name="title" placeholder="Title" required></div>
    <div class="form-row"><input name="author" placeholder="Author"></div>
    <div class="form-row"><input name="category" placeholder="Category"></div>
    <div class="form-row"><input type="file" name="pdf" accept="application/pdf" required></div>
    <button class="primary">Upload</button>
  </form>
</div>
</body></html>