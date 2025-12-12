<?php
require_once "Kereta.php";
$kereta = new Kereta();

if (isset($_POST['tambah'])) {
    $kereta->insert($_POST['nama'], $_POST['tujuan'], $_POST['harga']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tiket Kereta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Tiket Kereta</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama Kereta" required>
    <input type="text" name="tujuan" placeholder="Tujuan" required>
    <input type="number" name="harga" placeholder="Harga" required>

    <button type="submit" name="tambah">Simpan</button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>

</body>
</html>
