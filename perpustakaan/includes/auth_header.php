<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman ?? 'Masuk') ?> · PustakaKu</title>
  <script>try{var t=localStorage.getItem('theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
  <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
</head>
<body class="auth-body">
<div class="auth">
  <section class="auth-side">
    <a href="login.php" class="logo">
      <span class="logo-mark"><?= icon('book', 22) ?></span>
      <span class="logo-text">Pustaka<b>Ku</b><small>Sistem Perpustakaan</small></span>
    </a>
    <div class="auth-hero">
      <div class="auth-emoji" aria-hidden="true">📚</div>
      <h2>Kelola koleksi buku dengan mudah.</h2>
      <p>Tambah, lihat, perbarui stok, dan hapus buku dalam satu dashboard yang rapi.</p>
      <ul>
        <li><?= icon('check', 16) ?> Dashboard ringkasan koleksi</li>
        <li><?= icon('check', 16) ?> Pantau stok menipis &amp; habis</li>
        <li><?= icon('check', 16) ?> Pencarian &amp; filter kategori</li>
      </ul>
    </div>
  </section>

  <section class="auth-main">
    <button class="icon-btn auth-theme" id="btnTheme" aria-label="Ganti tema">
      <span class="ic-moon"><?= icon('moon') ?></span><span class="ic-sun"><?= icon('sun') ?></span>
    </button>
    <div class="auth-box">
