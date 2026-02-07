<?php
require_once __DIR__ . '/inc/functions.php';
logout_user();
header('Location: login.php');
exit;
?>