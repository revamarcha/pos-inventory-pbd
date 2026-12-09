<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($koneksi, "DELETE FROM role WHERE idrole = $id");
}

header("Location: role.php");
exit;
?>