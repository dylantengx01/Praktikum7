<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$stmt       = $pdo->query("SELECT id, judul, genre, rilis, harga FROM game ORDER BY judul ASC");
$daftarGame = $stmt->fetchAll();
$berhasil   = isset($_GET["berhasil"]);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Inventaris Koleksi Game</title>
</head>
<body>
    <h1>Inventaris Koleksi Game</h1>

    <?php if ($berhasil): ?>
        <p><strong>Koleksi game baru berhasil disimpan!</strong></p>
    <?php endif; ?>

    <p>
        <a href="tambah.php">+ Tambah Game</a> |
        <a href="cari.php">Cari Game</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Game</th>
                <th>Genre</th>
                <th>Tahun Rilis</th>
                <th>Harga (Rp)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarGame as $g): ?>
                <tr>
                    <td><?= e((string) $g["id"]) ?></td>
                    <td><?= e($g["judul"]) ?></td>
                    <td><?= e($g["genre"]) ?></td>
                    <td><?= e((string) $g["rilis"]) ?></td>
                    <td>Rp <?= number_format((int) $g["harga"], 0, ",", ".") ?></td>
                    <td><a href="detail.php?id=<?= urlencode((string) $g["id"]) ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
