<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE idbarang = $id");
}

header("Location: barang.php");
exit;
?>