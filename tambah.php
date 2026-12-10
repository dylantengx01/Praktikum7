<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$errors   = [];
$judul    = "";
$genre    = "";
$rilis    = "";
$harga    = "0";
$maxYear  = (int) date("Y") + 1;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $rilis = trim($_POST["rilis"] ?? "");
    $harga = trim($_POST["harga"] ?? "0");

    if ($judul === "") {
        $errors["judul"] = "Judul game wajib diisi.";
    } elseif (mb_strlen($judul) > 150) {
        $errors["judul"] = "Judul game maksimal 150 karakter.";
    }

    if ($genre === "") {
        $errors["genre"] = "Genre wajib diisi.";
    } elseif (mb_strlen($genre) > 100) {
        $errors["genre"] = "Genre maksimal 100 karakter.";
    }

    if (!preg_match('/^\d{4}$/', $rilis) || (int) $rilis < 1980 || (int) $rilis > $maxYear) {
        $errors["rilis"] = "Tahun rilis harus 4 digit antara 1980 sampai $maxYear.";
    }

    if ($harga === "") {
        $harga = "0";
    } elseif (!preg_match('/^\d+$/', $harga)) {
        $errors["harga"] = "Harga harus berupa angka bulat >= 0.";
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO game (judul, genre, rilis, harga) VALUES (:judul, :genre, :rilis, :harga)"
        );
        $stmt->execute([
            "judul" => $judul,
            "genre" => $genre,
            "rilis" => (int) $rilis,
            "harga" => (int) $harga,
        ]);

        header("Location: index.php?berhasil=1");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Game</title>
</head>
<body>
    <h1>Tambah Koleksi Game</h1>
    <form method="post" action="tambah.php">
        <div>
            <label>Judul Game:</label><br>
            <input type="text" name="judul" value="<?= e($judul) ?>">
            <?php if (isset($errors["judul"])): ?><br><small style="color:red"><?= e($errors["judul"]) ?></small><?php endif; ?>
        </div><br>

        <div>
            <label>Genre:</label><br>
            <input type="text" name="genre" value="<?= e($genre) ?>">
            <?php if (isset($errors["genre"])): ?><br><small style="color:red"><?= e($errors["genre"]) ?></small><?php endif; ?>
        </div><br>

        <div>
            <label>Tahun Rilis:</label><br>
            <input type="number" name="rilis" value="<?= e($rilis) ?>">
            <?php if (isset($errors["rilis"])): ?><br><small style="color:red"><?= e($errors["rilis"]) ?></small><?php endif; ?>
        </div><br>

        <div>
            <label>Harga (Rp):</label><br>
            <input type="number" name="harga" value="<?= e($harga) ?>">
            <?php if (isset($errors["harga"])): ?><br><small style="color:red"><?= e($errors["harga"]) ?></small><?php endif; ?>
        </div><br>

        <button type="submit">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>
