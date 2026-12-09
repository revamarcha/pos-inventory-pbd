<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM margin_penjualan WHERE idmargin_penjualan = $id");
}

header("Location: margin.php");
exit;
?>