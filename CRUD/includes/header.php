<?php
require_once __DIR__ . '/../config/koneksi.php';
$halaman_aktif = $halaman_aktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman ?? 'Perpustakaan') ?> · Perpustakaan</title>
  <script>try{var t=localStorage.getItem('theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="overlay" id="overlay"></div>

<aside class="sidebar" id="sidebar">
  <a href="index.php" class="logo">
    <span class="logo-mark"><?= icon('book', 22) ?></span>
    <span class="logo-text">Pustaka<b>Ku</b><small>Sistem Perpustakaan</small></span>
  </a>

  <div class="menu-label">Menu Utama</div>
  <nav class="menu">
    <a href="index.php"  class="<?= $halaman_aktif === 'dashboard' ? 'active' : '' ?>"><?= icon('dashboard') ?><span>Dashboard</span></a>
    <a href="buku.php"   class="<?= $halaman_aktif === 'buku'      ? 'active' : '' ?>"><?= icon('layers') ?><span>Daftar Buku</span></a>
    <a href="tambah.php" class="<?= $halaman_aktif === 'tambah'    ? 'active' : '' ?>"><?= icon('plus') ?><span>Tambah Buku</span></a>
  </nav>

  <div class="side-card">
    <div class="side-card-ic"><?= icon('info', 18) ?></div>
    <p><b>Tips:</b> Gunakan tombol <b>+</b> / <b>−</b> di Daftar Buku untuk mengubah stok dengan cepat.</p>
  </div>
</aside>

<!-- AREA KONTEN -->
<div class="main-wrap">
  <header class="navbar">
    <button class="icon-btn only-mobile" id="btnMenu" aria-label="Buka menu"><?= icon('menu') ?></button>
    <div class="nav-title">
      <h2><?= e($judul_halaman ?? '') ?></h2>
      <span><?= e(tanggal_id()) ?></span>
    </div>

    <form action="buku.php" method="get" class="nav-search">
      <?= icon('search', 18) ?>
      <input type="search" name="q" placeholder="Cari judul, penulis, kode…" aria-label="Cari buku">
    </form>

    <button class="icon-btn" id="btnTheme" aria-label="Ganti tema">
      <span class="ic-moon"><?= icon('moon') ?></span><span class="ic-sun"><?= icon('sun') ?></span>
    </button>
    <a href="tambah.php" class="btn btn-primary hide-mobile"><?= icon('plus', 18) ?> Buku Baru</a>
    <div class="avatar" title="Administrator">AD</div>
  </header>

  <main class="content">
