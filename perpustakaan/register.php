<?php
// REGISTER - buat akun baru (password disimpan dalam bentuk hash)
$judul_halaman = 'Daftar';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
hanya_tamu();

$errors = [];
$d = ['nama_lengkap' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($d as $k => $_) $d[$k] = trim($_POST[$k] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($d['nama_lengkap'] === '') $errors[] = 'Nama lengkap wajib diisi.';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $d['username']))
        $errors[] = 'Username 3–30 karakter, hanya huruf, angka, dan underscore.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirmasi) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $cek = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
        $cek->execute([$d['username'], $d['email']]);
        foreach ($cek->fetchAll() as $r) {
            if (strcasecmp($r['username'], $d['username']) === 0) $errors['u'] = 'Username sudah digunakan.';
            if (strcasecmp($r['email'], $d['email']) === 0)       $errors['e'] = 'Email sudah terdaftar.';
        }
    }

    if (!$errors) {
        $pdo->prepare('INSERT INTO users (nama_lengkap, username, email, password) VALUES (?,?,?,?)')
            ->execute([$d['nama_lengkap'], $d['username'], $d['email'], password_hash($password, PASSWORD_DEFAULT)]);
        set_flash('success', 'Akun berhasil dibuat! Silakan login.');
        header('Location: login.php');
        exit;
    }
}

include 'includes/auth_header.php';
?>
<h1>Buat akun baru ✨</h1>
<p class="muted">Isi data berikut untuk mulai menggunakan PustakaKu.</p>

<?php if ($errors): ?>
  <div class="alert alert-error"><?= icon('alert', 18) ?><div><?php foreach ($errors as $er) echo e($er) . '<br>'; ?></div></div>
<?php endif; ?>

<form method="post" class="auth-form" autocomplete="off">
  <label>Nama Lengkap
    <span class="input-ic"><?= icon('user', 18) ?>
      <input type="text" name="nama_lengkap" value="<?= e($d['nama_lengkap']) ?>" placeholder="Nama lengkap Anda" required autofocus>
    </span>
  </label>
  <div class="two">
    <label>Username
      <span class="input-ic"><?= icon('user', 18) ?>
        <input type="text" name="username" value="<?= e($d['username']) ?>" placeholder="username" required>
      </span>
    </label>
    <label>Email
      <span class="input-ic"><?= icon('mail', 18) ?>
        <input type="email" name="email" value="<?= e($d['email']) ?>" placeholder="nama@email.com" required>
      </span>
    </label>
  </div>
  <label>Password
    <span class="input-ic"><?= icon('lock', 18) ?>
      <input type="password" name="password" id="pw1" placeholder="Minimal 6 karakter" required>
      <button type="button" class="eye" data-toggle-pw="pw1" aria-label="Lihat password"><?= icon('eye', 18) ?></button>
    </span>
  </label>
  <label>Konfirmasi Password
    <span class="input-ic"><?= icon('lock', 18) ?>
      <input type="password" name="konfirmasi" id="pw2" placeholder="Ulangi password" required>
      <button type="button" class="eye" data-toggle-pw="pw2" aria-label="Lihat password"><?= icon('eye', 18) ?></button>
    </span>
  </label>
  <button type="submit" class="btn btn-primary btn-block">Daftar</button>
</form>

<p class="auth-alt">Sudah punya akun? <a href="login.php">Masuk</a></p>
<?php include 'includes/auth_footer.php'; ?>
