<?php
// Dashboard: ringkasan perpustakaan
$judul_halaman = 'Dashboard';
$halaman_aktif = 'dashboard';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
wajib_login();

$s = $pdo->query('SELECT COUNT(*) AS judul, COALESCE(SUM(stok),0) AS eks,
                  COALESCE(SUM(stok BETWEEN 1 AND 2),0) AS menipis, COALESCE(SUM(stok = 0),0) AS habis FROM buku')->fetch();
$kategori = $pdo->query('SELECT kategori, COUNT(*) AS jml, SUM(stok) AS stok FROM buku GROUP BY kategori ORDER BY jml DESC')->fetchAll();
$terbaru  = $pdo->query('SELECT * FROM buku ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();
$perhatian = $pdo->query('SELECT * FROM buku WHERE stok <= 2 ORDER BY stok ASC, judul ASC LIMIT 5')->fetchAll();
$maks = $kategori ? max(array_column($kategori, 'jml')) : 1;

$jam = (int)date('G');
$salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

include 'includes/header.php';
?>
<section class="hero">
  <div>
    <h1><?= $salam ?>, <?= e(explode(' ', $_SESSION['user']['nama'])[0]) ?>! 👋</h1>
    <p>Kelola koleksi buku perpustakaan dengan mudah. Saat ini ada <b><?= (int)$s['judul'] ?> judul</b> dengan total <b><?= (int)$s['eks'] ?> eksemplar</b>.</p>
    <div class="hero-actions">
      <a href="tambah.php" class="btn btn-light"><?= icon('plus', 18) ?> Tambah Buku</a>
      <a href="buku.php" class="btn btn-ghost">Lihat Semua Buku</a>
    </div>
  </div>
  <div class="hero-art" aria-hidden="true">📚</div>
</section>

<section class="stats">
  <div class="stat"><div class="stat-ic g1"><?= icon('book', 24) ?></div>
    <div><span>Total Judul</span><strong><?= (int)$s['judul'] ?></strong></div></div>
  <div class="stat"><div class="stat-ic g2"><?= icon('layers', 24) ?></div>
    <div><span>Total Eksemplar</span><strong><?= (int)$s['eks'] ?></strong></div></div>
  <div class="stat"><div class="stat-ic g3"><?= icon('alert', 24) ?></div>
    <div><span>Stok Menipis</span><strong><?= (int)$s['menipis'] ?></strong></div></div>
  <div class="stat"><div class="stat-ic g4"><?= icon('ban', 24) ?></div>
    <div><span>Stok Habis</span><strong><?= (int)$s['habis'] ?></strong></div></div>
</section>

<section class="cols">
  <div class="card">
    <div class="card-head"><h3>Buku Terbaru</h3><a href="buku.php" class="link">Lihat semua →</a></div>
    <ul class="list">
      <?php if (!$terbaru): ?><li class="empty-sm">Belum ada buku.</li><?php endif; ?>
      <?php foreach ($terbaru as $b): [$lbl,$cls] = status_stok((int)$b['stok']); ?>
      <li>
        <div class="cover" style="background:<?= warna_kategori($b['kategori']) ?>"><?= e(mb_strtoupper(mb_substr($b['judul'],0,1))) ?></div>
        <div class="grow"><b><?= e($b['judul']) ?></b><small><?= e($b['penulis']) ?> · <?= e($b['edisi']) ?></small></div>
        <span class="pill pill-<?= $cls ?>"><?= $b['stok'] ?> · <?= $lbl ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="card">
    <div class="card-head"><h3>Perlu Perhatian</h3><span class="muted-sm">Stok ≤ 2</span></div>
    <ul class="list">
      <?php if (!$perhatian): ?><li class="empty-sm">🎉 Semua stok aman!</li><?php endif; ?>
      <?php foreach ($perhatian as $b): [$lbl,$cls] = status_stok((int)$b['stok']); ?>
      <li>
        <div class="cover" style="background:<?= warna_kategori($b['kategori']) ?>"><?= e(mb_strtoupper(mb_substr($b['judul'],0,1))) ?></div>
        <div class="grow"><b><?= e($b['judul']) ?></b><small><?= e($b['kode_buku']) ?></small></div>
        <a href="edit.php?id=<?= $b['id'] ?>" class="pill pill-<?= $cls ?>"><?= $lbl ?> · Isi stok</a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="card">
  <div class="card-head"><h3>Koleksi per Kategori</h3></div>
  <div class="bars">
    <?php if (!$kategori): ?><p class="empty-sm">Belum ada data.</p><?php endif; ?>
    <?php foreach ($kategori as $k): ?>
      <a class="bar-row" href="buku.php?kategori=<?= urlencode($k['kategori']) ?>">
        <span class="bar-name"><?= e($k['kategori']) ?></span>
        <span class="bar-track"><span class="bar-fill" style="width:<?= round($k['jml'] / $maks * 100) ?>%;background:<?= warna_kategori($k['kategori']) ?>"></span></span>
        <span class="bar-val"><?= $k['jml'] ?> judul · <?= (int)$k['stok'] ?> eks</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
