<?php
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $st = $pdo->prepare('SELECT judul FROM buku WHERE id = ?');
    $st->execute([$id]);
    $b = $st->fetch();

    if ($b) {
        $pdo->prepare('DELETE FROM buku WHERE id = ?')->execute([$id]);
        set_flash('success', 'Buku "' . $b['judul'] . '" berhasil dihapus.');
    } else {
        set_flash('error', 'Buku tidak ditemukan.');
    }
}
header('Location: buku.php');
exit;
