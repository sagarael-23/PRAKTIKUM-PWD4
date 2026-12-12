<?php

require_once 'Kucing.php';
require_once 'Anjing.php';

$kucing = new Kucing("Tom", 3);
$anjing = new Anjing("Bruno", 5);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
</head>
<body>
    <h1>Data Hewan</h1>

    <?php foreach ($daftarHewan as $hewan): ?>
        <p>
            Nama  : <?= $hewan->getNama() ?><br>
            Umur  : <?= $hewan->getUmur() ?> tahun<br>
            Jenis : <?= $hewan->getJenis() ?><br>
            Suara : <?= $hewan->getSuara() ?>
        </p>
        <hr>
    <?php endforeach; ?>
</body>
</html>