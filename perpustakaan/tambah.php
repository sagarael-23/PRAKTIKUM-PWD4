<?php
// CREATE - tambah buku baru
$judul_halaman = 'Tambah Buku';
$halaman_aktif = 'tambah';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
wajib_login();
require_once 'includes/validasi.php';

$mode = 'tambah';
$errors = [];
$data = ['kode_buku'=>'','judul'=>'','penulis'=>'','penerbit'=>'','tahun_terbit'=>date('Y'),'edisi'=>'Edisi 1','kategori'=>'','stok'=>1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ambil_input_buku();
    $errors = validasi_buku($data);

    if (!$errors) {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM buku WHERE kode_buku = ?');
        $cek->execute([$data['kode_buku']]);
        if ($cek->fetchColumn() > 0) $errors[] = 'Kode buku sudah dipakai.';
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun_terbit, edisi, kategori, stok)
                             VALUES (:kode_buku,:judul,:penulis,:penerbit,:tahun_terbit,:edisi,:kategori,:stok)');
        $st->execute($data);
        set_flash('success', 'Buku "' . $data['judul'] . '" berhasil ditambahkan.');
        header('Location: buku.php'); exit;
    }
}

include 'includes/header.php';
?>
<div class="page-head"><div><h1>Tambah Buku Baru</h1><p class="muted">Daftarkan buku baru ke koleksi perpustakaan.</p></div></div>
<?php include 'includes/form_buku.php'; ?>
<?php include 'includes/footer.php'; ?>
