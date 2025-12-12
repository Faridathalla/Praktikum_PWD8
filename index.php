<?php
require_once "Kereta.php";
$kereta = new Kereta();

// Hapus data
if (isset($_GET['hapus'])) {
    $kereta->delete($_GET['hapus']);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Harga Tiket Kereta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Daftar Harga Tiket Kereta</h2>

<a href="tambah.php" class="btn">+ Tambah Tiket</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Kereta</th>
        <th>Tujuan</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = $kereta->getAll();
    while ($row = $data->fetch_assoc()) {
        echo "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['nama_kereta']}</td>
            <td>{$row['tujuan']}</td>
            <td>Rp " . number_format($row['harga']) . "</td>
            <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='index.php?hapus={$row['id']}' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>
