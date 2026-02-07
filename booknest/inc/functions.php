<?php
require_once __DIR__ . '/../error_show.php';
require_once __DIR__ . '/../config.php';

// CSRF token functions
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function verify_csrf($token) {
    return !empty($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}
function current_user() {
    return $_SESSION['user'] ?? null;
}
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php'); exit;
    }
}
function is_admin() {
    return is_logged_in() && (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin');
}

// register user
function register_user($name, $email, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) throw new Exception('Email already registered.');
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = ($pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() == 0) ? 'admin' : 'user';
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role,created_at) VALUES (?,?,?,?,NOW())');
    $stmt->execute([$name, $email, $hash, $role]);
    return $pdo->lastInsertId();
}

function login_user($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password'])) {
        unset($u['password']);
        $_SESSION['user'] = $u;
        return true;
    }
    return false;
}

function logout_user() {
    session_unset();
    session_destroy();
}

function save_book($user_id, $title, $author, $category, $filename, $mime, $size) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO books (user_id,title,author,category,filename,mime,size,created_at) VALUES (?,?,?,?,?,?,?,NOW())');
    $stmt->execute([$user_id, $title, $author, $category, $filename, $mime, $size]);
    return $pdo->lastInsertId();
}

function get_books($limit = 100) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT b.*, u.name as uploader FROM books b JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC LIMIT ?');
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_book($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT b.*, u.name as uploader FROM books b JOIN users u ON u.id = b.user_id WHERE b.id = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function delete_book($id) {
    global $pdo;
    $book = get_book($id);
    if ($book) {
        $fp = UPLOAD_DIR . '/' . $book['filename'];
        if (file_exists($fp)) unlink($fp);
        $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
        return true;
    }
    return false;
}
?>