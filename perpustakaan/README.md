# PustakaKu — Website Perpustakaan (PHP + MySQL)

## Cara menjalankan
1. Nyalakan **Apache** dan **MySQL** (XAMPP / Laragon).
2. Salin folder `perpustakaan` ke `htdocs` / `www`.
3. phpMyAdmin → **Import** → pilih `database.sql` (sudah termasuk tabel `users`).
   *Jika database sudah pernah di-import sebelumnya, import `migrasi_users.sql` saja.*
4. Cek `config/koneksi.php` (default user `root`, password kosong).
5. Buka `http://localhost/perpustakaan/` → akan diarahkan ke halaman **login**. Klik *Daftar* untuk membuat akun pertama.

## Halaman & CRUD
| Halaman | File | Fungsi |
|---|---|---|
| Dashboard | `index.php` | Ringkasan statistik, buku terbaru, stok menipis, koleksi per kategori |
| Daftar Buku (Read) | `buku.php` | Tabel, pencarian, filter kategori, tombol +/− stok (Update cepat) |
| Tambah (Create) | `tambah.php` | Form tambah buku + validasi |
| Edit (Update) | `edit.php` | Ubah edisi, stok, dan data lain |
| Hapus (Delete) | `hapus.php` | Hapus lewat modal konfirmasi (POST) |

## Fitur desain
Sidebar + navbar sticky, mode gelap/terang, notifikasi toast, modal hapus, badge status stok, responsif (sidebar jadi drawer di HP).

## Autentikasi (Pertemuan 10)
| Fitur | File | Keterangan |
|---|---|---|
| Register | `register.php` | Validasi input, cek username/email unik, password di-hash (`password_hash`) |
| Login | `login.php` | Login pakai username/email, `password_verify`, `session_regenerate_id`, data user disimpan di `$_SESSION['user']` |
| Logout | `logout.php` | Hapus data session & cookie session |
| Proteksi halaman | `config/auth.php` | `wajib_login()` dipasang di semua halaman CRUD; tanpa login otomatis ke `login.php` |
