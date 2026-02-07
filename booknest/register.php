<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';
$err=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $err='Security token mismatch.'; }
    else {
        try {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if (!$name || !$email || !$password) throw new Exception('All fields required.');
            register_user($name, $email, $password);
            $success = 'Registration successful. You can login now.';
        } catch (Exception $e) { $err = $e->getMessage(); }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title><link rel="stylesheet" href="css/styles.css"></head><body>
<div class="container">
  <a href="index.php" class="logo">BOOK NEST</a>
  <h3>Register</h3>
  <?php if($err): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <?php if($success): ?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
    <div class="form-row"><input name="name" placeholder="Full name" required></div>
    <div class="form-row"><input name="email" type="email" placeholder="Email" required></div>
    <div class="form-row"><input name="password" type="password" placeholder="Password" required></div>
    <button class="primary">Register</button>
  </form>
  <p>Already have account? <a href="login.php">Login</a></p>
</div>
</body></html>