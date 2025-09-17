<?php
// admin/login_action.php
require_once __DIR__ . '/../includes/config.php';

// validasi input
if (empty($_POST['email']) || empty($_POST['password'])) {
    header('Location: ' . BASE_URL . '/admin/login.php?error=1');
    exit;
}

// validasi format email
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
if (!$email) {
    header('Location: ' . BASE_URL . '/admin/login.php?error=1');
    exit;
}

$password = $_POST['password'];

// ambil user berdasarkan email
$stmt = $pdo->prepare('SELECT id, password_hash, name FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

// cek user & password
if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
    // login sukses — set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'] ?? '';
    header('Location: ' . BASE_URL . '/admin/index.php');
    exit;
}

// login gagal
header('Location: ' . BASE_URL . '/admin/login.php?error=1');
exit;
