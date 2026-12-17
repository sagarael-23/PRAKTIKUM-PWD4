<?php
// READ - daftar buku + cari + filter kategori + ubah stok cepat
$judul_halaman = 'Daftar Buku';
$halaman_aktif = 'buku';
require_once 'config/koneksi.php';
require_once 'config/auth.php';
wajib_login();

$q   = trim($_GET['q'] ?? '');
$kat = trim($_GET['kategori'] ?? '');

// Ubah stok cepat (+/-) -> bagian dari UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_stok'])) {
    $ubah = $_POST['aksi_stok'] === 'tambah' ? 1 : -1;
    $pdo->prepare('UPDATE buku SET stok = GREATEST(stok + ?, 0) WHERE id = ?')->execute([$ubah, (int)($_POST['id'] ?? 0)]);
    header('Location: buku.php?' . http_build_query(array_filter(['q' => $q, 'kategori' => $kat])));
    exit;
}

$where = []; $par = [];
if ($q !== '')   { $where[] = '(judul LIKE :q OR penulis LIKE :q OR kode_buku LIKE :q OR penerbit LIKE :q)'; $par[':q'] = "%$q%"; }
if ($kat !== '') { $where[] = 'kategori = :k'; $par[':k'] = $kat; }
$sql = 'SELECT * FROM buku' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC';
$st = $pdo->prepare($sql); $st->execute($par);
$buku = $st->fetchAll();

$semua_kat = $pdo->query('SELECT kategori, COUNT(*) jml FROM buku GROUP BY kategori ORDER BY kategori')->fetchAll();
$total = $pdo->query('SELECT COUNT(*) FROM buku')->fetchColumn();

include 'includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Daftar Buku</h1>
    <p class="muted">Menampilkan <b><?= count($buku) ?></b> dari <?= $total ?> buku<?= $q ? ' untuk “' . e($q) . '”' : '' ?>.</p>
  </div>
  <a href="tambah.php" class="btn btn-primary"><?= icon('plus', 18) ?> Tambah Buku</a>
</div>

<div class="chips">
  <a href="buku.php<?= $q ? '?q=' . urlencode($q) : '' ?>" class="chip <?= $kat === '' ? 'active' : '' ?>">Semua <span><?= $total ?></span></a>
  <?php foreach ($semua_kat as $k): ?>
    <a href="buku.php?<?= http_build_query(array_filter(['q' => $q, 'kategori' => $k['kategori']])) ?>"
       class="chip <?= $kat === $k['kategori'] ? 'active' : '' ?>"><?= e($k['kategori']) ?> <span><?= $k['jml'] ?></span></a>
  <?php endforeach; ?>
</div>

<div class="card table-card">
  <div class="table-wrap">
  <table>
    <thead>
      <tr><th>Buku</th><th>Penerbit</th><th>Edisi</th><th>Kategori</th><th class="center">Stok</th><th class="center">Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$buku): ?>
      <tr><td colspan="6"><div class="empty"><div class="empty-ic">🔍</div><b>Buku tidak ditemukan</b>
        <p>Coba kata kunci lain atau tambahkan buku baru.</p><a href="tambah.php" class="btn btn-primary">Tambah Buku</a></div></td></tr>
    <?php endif; ?>
    <?php foreach ($buku as $b): [$lbl,$cls] = status_stok((int)$b['stok']); ?>
      <tr>
        <td>
          <div class="book-cell">
            <div class="cover" style="background:<?= warna_kategori($b['kategori']) ?>"><?= e(mb_strtoupper(mb_substr($b['judul'],0,1))) ?></div>
            <div><b><?= e($b['judul']) ?></b><small><?= e($b['penulis']) ?> · <code><?= e($b['kode_buku']) ?></code></small></div>
          </div>
        </td>
        <td><?= e($b['penerbit']) ?><small class="block"><?= e($b['tahun_terbit']) ?></small></td>
        <td><?= e($b['edisi']) ?></td>
        <td><span class="badge" style="--c:<?= crc32(strtolower($b['kategori'])) % 360 ?>"><?= e($b['kategori']) ?></span></td>
        <td class="center">
          <form method="post" class="stok">
            <input type="hidden" name="id" value="<?= $b['id'] ?>">
            <button name="aksi_stok" value="kurang" class="mini" title="Kurangi stok" aria-label="Kurangi stok">−</button>
            <span class="stok-num"><?= $b['stok'] ?></span>
            <button name="aksi_stok" value="tambah" class="mini" title="Tambah stok" aria-label="Tambah stok">+</button>
          </form>
          <span class="pill pill-<?= $cls ?> mt"><?= $lbl ?></span>
        </td>
        <td class="center nowrap">
          <a href="edit.php?id=<?= $b['id'] ?>" class="act act-edit" title="Edit"><?= icon('edit', 18) ?></a>
          <button type="button" class="act act-del" title="Hapus" data-hapus data-id="<?= $b['id'] ?>" data-judul="<?= e($b['judul']) ?>"><?= icon('trash', 18) ?></button>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
