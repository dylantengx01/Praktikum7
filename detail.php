<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    exit("ID game tidak valid.");
}

$stmt = $pdo->prepare("SELECT * FROM game WHERE id = :id");
$stmt->execute(["id" => $id]);
$game = $stmt->fetch();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Game</title>
</head>
<body>
    <?php if ($game === false): ?>
        <p>Data game tidak ditemukan.</p>
    <?php else: ?>
        <h1><?= e($game["judul"]) ?></h1>
        <ul>
            <li><strong>Genre:</strong> <?= e($game["genre"]) ?></li>
            <li><strong>Tahun Rilis:</strong> <?= e((string) $game["rilis"]) ?></li>
            <li><strong>Harga:</strong> Rp <?= number_format((int) $game["harga"], 0, ",", ".") ?></li>
        </ul>
    <?php endif; ?>
    <p><a href="index.php">Kembali ke daftar</a></p>
</body>
</html>
