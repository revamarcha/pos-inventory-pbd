<?php
//include 'cek_akses.php';
include 'koneksi.php';
include 'koneksi.php';
if (!isset($conn)) { if (isset($koneksi)) $conn = $koneksi; elseif (isset($con)) $conn = $con; elseif (isset($db)) $conn = $db; }

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_satuan']);
    mysqli_query($conn, "INSERT INTO satuan (nama_satuan, status) VALUES ('$nama', 1)");
    header("Location: satuan.php"); exit;
}
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM satuan WHERE idsatuan = $id");
    header("Location: satuan.php"); exit;
}
$data = mysqli_query($conn, "SELECT * FROM view_master_satuan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Satuan - POS Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h3>POS-INVENTORY</h3>
        <ul><li><a href="dashboard.php">Dashboard</a></li></ul>
        <p>Data Master</p>
        <ul>
            <li><a href="role.php">Data Role</a></li>
            <li><a href="user.php">Data User</a></li>
            <li><a href="satuan.php" class="active">Data Satuan</a></li>
            <li><a href="vendor.php">Data Vendor</a></li>
            <li><a href="barang.php">Data Barang</a></li>
            <li><a href="margin.php">Data Margin</a></li>
        </ul>
        <p>Transaksi</p>
        <ul>
            <li><a href="pengadaan.php">Pengadaan</a></li>
            <li><a href="penerimaan.php">Penerimaan</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
        </ul>
        <p>Laporan</p>
        <ul>
            <li><a href="kartu_stok.php">Kartu Stok</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-box"><h2>Data Master Satuan</h2><p></p></div>
        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group"><label>Nama Satuan</label><input type="text" name="nama_satuan" required></div>
                <div><button type="submit" name="tambah">+ Tambah Satuan</button></div>
            </form>
        </div>
        <div class="card-box">
            <table>
                <thead><tr><th>ID Satuan</th><th>Nama Satuan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['idsatuan']; ?></td>
                        <td><?= $r['nama_satuan']; ?></td>
                        <td><?= $r['status'] == 1 ? 'Aktif' : 'Nonaktif'; ?></td>
                        <td><a href="satuan.php?hapus=<?= $r['idsatuan']; ?>" class="btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>