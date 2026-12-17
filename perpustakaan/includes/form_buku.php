<?php
// Variabel: $data, $errors, $mode ('tambah'|'edit')
$kategori_list = ['Novel','Teknologi','Sains','Pengembangan Diri','Sejarah','Agama','Komik','Lainnya'];
?>
<form method="post" class="card form-card" autocomplete="off">
  <div class="card-head">
    <div>
      <h3><?= $mode === 'edit' ? 'Perbarui Data Buku' : 'Informasi Buku' ?></h3>
      <p class="muted"><?= $mode === 'edit' ? 'Ubah edisi, stok, atau data lainnya lalu simpan.' : 'Isi data buku dengan lengkap. Kolom bertanda * wajib diisi.' ?></p>
    </div>
  </div>

  <?php if ($errors): ?>
    <div class="alert alert-error"><?= icon('alert', 18) ?>
      <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <div class="grid">
    <label>Kode Buku *
      <input type="text" name="kode_buku" value="<?= e($data['kode_buku']) ?>" placeholder="Contoh: BK-006" required>
    </label>
    <label>Kategori *
      <select name="kategori" required>
        <option value="">Pilih kategori…</option>
        <?php foreach ($kategori_list as $k): ?>
          <option <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="full">Judul Buku *
      <input type="text" name="judul" value="<?= e($data['judul']) ?>" placeholder="Judul lengkap buku" required>
    </label>
    <label>Penulis *
      <input type="text" name="penulis" value="<?= e($data['penulis']) ?>" placeholder="Nama penulis" required>
    </label>
    <label>Penerbit *
      <input type="text" name="penerbit" value="<?= e($data['penerbit']) ?>" placeholder="Nama penerbit" required>
    </label>
    <label>Tahun Terbit *
      <input type="number" name="tahun_terbit" min="1500" max="<?= date('Y') ?>" value="<?= e($data['tahun_terbit']) ?>" required>
    </label>
    <label>Edisi *
      <input type="text" name="edisi" value="<?= e($data['edisi']) ?>" placeholder="Contoh: Edisi 2" required>
    </label>
    <label>Jumlah Stok *
      <input type="number" name="stok" min="0" value="<?= e($data['stok']) ?>" required>
      <small class="hint">Stok 1–2 ditandai “Menipis”, stok 0 ditandai “Habis”.</small>
    </label>
  </div>

  <div class="form-actions">
    <a href="buku.php" class="btn"><?= icon('back', 18) ?> Batal</a>
    <button type="submit" class="btn btn-primary"><?= icon('check', 18) ?> <?= $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Buku' ?></button>
  </div>
</form>
