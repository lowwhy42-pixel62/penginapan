<?php
need_login();
$cur = basename($_SERVER['PHP_SELF']);
$menu = [
  'index.php'   => ['Dashboard', '▦'],
  'booking.php' => ['Booking', '✎'],
  'kamar.php'   => ['Manajemen Kamar', '▤'],
  'tamu.php'    => ['Data Tamu', '☺'],
];
?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Dashboard') ?> - Sistem Penginapan</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="logo">Penginapan<span>Ku</span></div>
  <div class="clock"><small id="tgl"></small><b id="jam"></b></div>
  <nav>
    <?php foreach ($menu as $file => [$nama, $ikon]): ?>
      <a href="<?= $file ?>" class="<?= $cur === $file ? 'aktif' : '' ?>"><i><?= $ikon ?></i><?= $nama ?></a>
    <?php endforeach; ?>
    <a href="logout.php"><i>⏻</i>Keluar</a>
  </nav>
  <div class="sys-ok"><span class="dot"></span> Sistem terhubung<br><small>Semua sistem berjalan normal</small></div>
</aside>
<div class="main">
  <header class="topbar">
    <button class="burger" onclick="document.getElementById('sidebar').classList.toggle('buka')">☰</button>
    <span class="muted">PENGINAPAN DEMO</span>
    <span class="user"><b><?= e($_SESSION['user']['nama']) ?></b><small><?= e($_SESSION['user']['role']) ?></small></span>
  </header>
  <main class="content">
  <?php if ($m = flash()): ?><div class="alert ok"><?= e($m) ?></div><?php endif; ?>
