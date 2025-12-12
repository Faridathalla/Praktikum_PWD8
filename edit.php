<?php
require_once "Kereta.php";
$kereta = new Kereta();

if (!isset($_GET['id'])) {
    header("Location: index.php");
}

$data = $kereta->getById($_GET['id']);

// Update data
if (isset($_POST['update'])) {
    $kereta->update($_POST['id'], $_POST['nama'], $_POST['tujuan'], $_POST['harga']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket Kereta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>✏ Edit Tiket Kereta</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <input type="text" name="nama" value="<?= $data['nama_kereta'] ?>" required>
    <input type="text" name="tujuan" value="<?= $data['tujuan'] ?>" required>
    <input type="number" name="harga" value="<?= $data['harga'] ?>" required>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>

</body>
</html>
