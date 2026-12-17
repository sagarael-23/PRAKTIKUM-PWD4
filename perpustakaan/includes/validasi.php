<?php
// Ambil & validasi input buku dari $_POST
function ambil_input_buku(): array {
    $f = ['kode_buku','judul','penulis','penerbit','tahun_terbit','edisi','kategori','stok'];
    $d = [];
    foreach ($f as $k) $d[$k] = trim($_POST[$k] ?? '');
    return $d;
}

function validasi_buku(array $d): array {
    $err = [];
    foreach (['kode_buku'=>'Kode buku','judul'=>'Judul','penulis'=>'Penulis','penerbit'=>'Penerbit','edisi'=>'Edisi','kategori'=>'Kategori'] as $k=>$label)
        if ($d[$k] === '') $err[] = "$label wajib diisi.";
    if (!ctype_digit($d['tahun_terbit']) || $d['tahun_terbit'] < 1500 || $d['tahun_terbit'] > date('Y'))
        $err[] = 'Tahun terbit tidak valid.';
    if (!ctype_digit($d['stok'])) $err[] = 'Stok harus berupa angka 0 atau lebih.';
    return $err;
}
