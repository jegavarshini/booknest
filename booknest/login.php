<?php
require_once __DIR__ . '/error_show.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/functions.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $err = 'Security token mismatch.';
    } else {
        if (login_user($_POST['email'] ?? '', $_POST['password'] ?? '')) {
            header('Location: dashboard.php');
            exit;
        } else {
            $err = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login | Book Nest</title>
  <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<div class="login-wrapper">

  <!-- BIG TITLE -->
  <h1 class="login-title">BOOK NEST</h1>

  <!-- LOGIN BOX -->
  <div class="login-box">

    <h2>Login</h2>

    <?php if ($err): ?>
      <div class="alert error"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>

      <button class="primary">Login</button>
    </form>

    <p class="small">
      No account? <a href="register.php">Register</a>
    </p>

  </div>
</div>

</body>
</html>
