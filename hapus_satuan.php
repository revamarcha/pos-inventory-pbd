<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM satuan WHERE idsatuan = $id");
}

header("Location: satuan.php");
exit;
?>