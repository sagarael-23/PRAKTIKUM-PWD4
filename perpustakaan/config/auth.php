<?php
// Fungsi bantu autentikasi berbasis SESSION
require_once __DIR__ . '/koneksi.php';

function sudah_login(): bool { return !empty($_SESSION['user']); }

// Pasang di atas setiap halaman yang wajib login
function wajib_login(): void {
    if (!sudah_login()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        header('Location: login.php');
        exit;
    }
}

// Pasang di halaman login/register: kalau sudah login, lempar ke dashboard
function hanya_tamu(): void {
    if (sudah_login()) { header('Location: index.php'); exit; }
}

function inisial(string $nama): string {
    $kata = preg_split('/\s+/', trim($nama));
    $i = mb_strtoupper(mb_substr($kata[0] ?? '?', 0, 1));
    if (count($kata) > 1) $i .= mb_strtoupper(mb_substr(end($kata), 0, 1));
    return $i;
}

// Tampilkan flash message sebagai alert (untuk halaman login/register)
function flash_inline(): void {
    if (empty($_SESSION['flash'])) return;
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    $cls = $f['type'] === 'success' ? 'alert-success' : 'alert-error';
    echo '<div class="alert ' . $cls . '">' . icon($f['type'] === 'success' ? 'check' : 'alert', 18) . '<div>' . e($f['msg']) . '</div></div>';
}
