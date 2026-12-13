<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q($pdo, "SELECT * FROM users WHERE username=?", [trim($_POST['username'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Sistem Penginapan</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page">
<form method="post" class="login-box">
  <div class="logo">Penginapan<span>Ku</span></div>
  <p class="muted">Masuk untuk mengelola data penginapan.</p>
  <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
  <label>Username</label><input name="username" required autofocus>
  <label>Password</label><input type="password" name="password" required>
  <button class="btn primary block">Masuk</button>
  <p class="muted small">Akun awal: admin / admin123</p>
</form>
</body></html>
