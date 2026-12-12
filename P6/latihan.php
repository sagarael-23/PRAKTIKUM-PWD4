<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan Pengulangan PHP</title>
  <style>
    body   { font-family: "Times New Roman", serif; margin: 30px; }
    table  { border-collapse: separate; border-spacing: 2px; border: 2px solid #999; }
    td, th { border: 2px solid #999; padding: 2px 4px; font-size: 18px; font-weight: normal; }
    .judul  { background: #ffffff; text-align: left; }
    .hijau  { background: #00e000; text-align: left; }   
    .kuning { background: #ffff00; text-align: left; }   
    .cyan   { background: #00ffff; text-align: left; }   
    td.hijau-kolom { width: 160px; }
  </style>
</head>
<body>

<h2>Latihan</h2>

<h3>1. Pengulangan 1 sampai 10 (hanya bilangan genap)</h3>
<p>
<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {         
        echo $i . " ";
    }
}
?>
</p>

<h3>2. Tabel Perkalian Matriks 10 x 10</h3>
<table>
  <tr>
    <td class="judul">bilangan</td>
    <?php for ($kolom = 1; $kolom <= 10; $kolom++) { ?>
      <td class="hijau"><?= $kolom ?></td>
    <?php } ?>
  </tr>

  <?php for ($baris = 1; $baris <= 10; $baris++) { ?>
  <tr>
    <td class="hijau hijau-kolom"><?= $baris ?></td>
    <?php
    for ($kolom = 1; $kolom <= 10; $kolom++) {
        $hasil = $baris * $kolom;
        $warna = ($hasil % 2 == 1) ? "kuning" : "cyan";   
        echo "<td class='$warna'>$hasil</td>";
    }
    ?>
  </tr>
  <?php } ?>
</table>

</body>
</html>