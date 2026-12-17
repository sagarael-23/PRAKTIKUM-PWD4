<?php
// UPDATE - ubah data buku (termasuk stok & edisi)
$judul_halaman = 'Edit Buku';
$halaman_aktif = 'buku';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
wajib_login();
require_once 'includes/validasi.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM buku WHERE id = ?');
$st->execute([$id]);
$data = $st->fetch();
if (!$data) { set_flash('error', 'Buku tidak ditemukan.'); header('Location: buku.php'); exit; }

$mode = 'edit';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ambil_input_buku();
    $errors = validasi_buku($data);

    if (!$errors) {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM buku WHERE kode_buku = ? AND id <> ?');
        $cek->execute([$data['kode_buku'], $id]);
        if ($cek->fetchColumn() > 0) $errors[] = 'Kode buku sudah dipakai buku lain.';
    }

    if (!$errors) {
        $data['id'] = $id;
        $up = $pdo->prepare('UPDATE buku SET kode_buku=:kode_buku, judul=:judul, penulis=:penulis, penerbit=:penerbit,
                             tahun_terbit=:tahun_terbit, edisi=:edisi, kategori=:kategori, stok=:stok WHERE id=:id');
        $up->execute($data);
        set_flash('success', 'Data buku "' . $data['judul'] . '" berhasil diperbarui.');
        header('Location: buku.php'); exit;
    }
}

include 'includes/header.php';
?>
<div class="page-head"><div><h1>Edit Buku</h1><p class="muted">Memperbarui: <b><?= e($data['judul']) ?></b></p></div></div>
<?php include 'includes/form_buku.php'; ?>
<?php include 'includes/footer.php'; ?>
