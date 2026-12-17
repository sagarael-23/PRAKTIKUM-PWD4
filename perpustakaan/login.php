<?php
// LOGIN - verifikasi username & password, simpan data ke SESSION
$judul_halaman = 'Masuk';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
hanya_tamu();

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
        $st->execute([$username, $username]);
        $user = $st->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);               // cegah session fixation
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'nama'     => $user['nama_lengkap'],
                'username' => $user['username'],
                'email'    => $user['email'],
            ];
            set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
            header('Location: index.php');
            exit;
        }
        $errors[] = 'Username/email atau password salah.';
    }
}

include 'includes/auth_header.php';
?>
<h1>Selamat datang 👋</h1>
<p class="muted">Masuk untuk mengelola perpustakaan.</p>

<?php flash_inline(); ?>
<?php if ($errors): ?>
  <div class="alert alert-error"><?= icon('alert', 18) ?><div><?php foreach ($errors as $er) echo e($er) . '<br>'; ?></div></div>
<?php endif; ?>

<form method="post" class="auth-form" autocomplete="on">
  <label>Username atau Email
    <span class="input-ic"><?= icon('user', 18) ?>
      <input type="text" name="username" value="<?= e($username) ?>" placeholder="Masukkan username / email" required autofocus>
    </span>
  </label>
  <label>Password
    <span class="input-ic"><?= icon('lock', 18) ?>
      <input type="password" name="password" id="pw" placeholder="Masukkan password" required>
      <button type="button" class="eye" data-toggle-pw="pw" aria-label="Lihat password"><?= icon('eye', 18) ?></button>
    </span>
  </label>
  <button type="submit" class="btn btn-primary btn-block">Masuk</button>
</form>

<p class="auth-alt">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
<?php include 'includes/auth_footer.php'; ?>
