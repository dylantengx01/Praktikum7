<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$kataKunci = trim($_GET["q"] ?? "");
$hasil     = [];

if ($kataKunci !== "") {
    $stmt = $pdo->prepare("SELECT * FROM game WHERE judul LIKE :q OR genre LIKE :q ORDER BY judul ASC");
    $stmt->execute(["q" => "%" . $kataKunci . "%"]);
    $hasil = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cari Koleksi Game</title>
</head>
<body>
    <h1>Cari Koleksi Game</h1>
    <form method="get" action="cari.php">
        <input type="text" name="q" value="<?= e($kataKunci) ?>" placeholder="Cari judul atau genre...">
        <button type="submit">Cari</button>
        <a href="index.php">Kembali</a>
    </form>

    <?php if ($kataKunci !== ""): ?>
        <p>Hasil pencarian "<strong><?= e($kataKunci) ?></strong>": <?= count($hasil) ?> game ditemukan.</p>
        <ul>
            <?php foreach ($hasil as $g): ?>
                <li>
                    <a href="detail.php?id=<?= urlencode((string) $g["id"]) ?>">
                        <?= e($g["judul"]) ?>
                    </a> — <?= e($g["genre"]) ?> (<?= e((string) $g["rilis"]) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
