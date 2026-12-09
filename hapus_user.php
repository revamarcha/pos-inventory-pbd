<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($koneksi, "DELETE FROM user WHERE iduser = $id");
}

header("Location: user.php");
exit;
?>