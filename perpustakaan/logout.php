<?php
// LOGOUT - hapus session sepenuhnya
require_once 'config/koneksi.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $c = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
}
session_destroy();

// mulai session baru hanya untuk membawa pesan
session_start();
set_flash('success', 'Anda berhasil keluar. Sampai jumpa!');
header('Location: login.php');
exit;
