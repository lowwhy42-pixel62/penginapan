<?php
// Koneksi database (versi sederhana)
session_start();
date_default_timezone_set('Asia/Jakarta');

$host = 'localhost';
$user = 'root';
$pass = '';          // kosong untuk XAMPP bawaan
$db   = 'rajadb';    // nama database kamu

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Koneksi gagal: ' . $e->getMessage());
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function need_login() {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
function q($pdo, $sql, $p = []) { $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function one($pdo, $sql, $p = []) { return q($pdo, $sql, $p)->fetchColumn(); }
function log_aktivitas($pdo, $judul, $detail, $jenis) {
    q($pdo, "INSERT INTO aktivitas (judul,detail,jenis) VALUES (?,?,?)", [$judul, $detail, $jenis]);
}
function flash($msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return; }
    $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m;
}
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }