<?php

//include 'cek_akses.php';
include 'koneksi.php';
include 'koneksi.php';

if (!isset($conn)) {
    if (isset($koneksi)) { $conn = $koneksi; }
    elseif (isset($con)) { $conn = $con; }
    elseif (isset($db)) { $conn = $db; }
}

// Mengambil data mutasi stok dari view_kartu_stok atau join tabel kartu_stok
$q_kartu_stok = mysqli_query($conn, "SELECT * FROM view_kartu_stok ORDER BY idkartu_stok DESC");
if (!$q_kartu_stok) {
    $q_kartu_stok = mysqli_query($conn, "SELECT ks.*, b.nama AS nama_barang FROM kartu_stok ks LEFT JOIN barang b ON ks.idbarang = b.idbarang ORDER BY ks.idkartu_stok DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok - POS Inventory</title>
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
            <li><a href="satuan.php">Data Satuan</a></li>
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
            <li><a href="kartu_stok.php" class="active">Kartu Stok</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="header-box">
            <h2>Kartu Stok Barang</h2>
            <p></p>
        </div>

        <div class="card-box">
            <h3>Mutasi Kartu Stok</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Kartu</th>
                        <th>Waktu</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($q_kartu_stok && mysqli_num_rows($q_kartu_stok) > 0): while($ks = mysqli_fetch_assoc($q_kartu_stok)): ?>
                    <tr>
                        <td><?= $ks['idkartu_stok']; ?></td>
                        <td><?= $ks['created_at']; ?></td>
                        <td><?= $ks['nama_barang'] ?? $ks['nama'] ?? ('Barang #' . $ks['idbarang']); ?></td>
                        <td><?= $ks['jenis_transaksi'] == 'M' ? 'Masuk (M)' : ($ks['jenis_transaksi'] == 'K' ? 'Keluar (K)' : $ks['jenis_transaksi']); ?></td>
                        <td>+<?= $ks['masuk']; ?></td>
                        <td><?= $ks['keluar']; ?></td>
                        <td><strong><?= $ks['stock'] ?? $ks['stok_akhir'] ?? $ks['stok'] ?? 0; ?></strong></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7">Belum ada data mutasi stok.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>