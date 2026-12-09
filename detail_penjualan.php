<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
/** @var mysqli $conn */

$id_filter = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$where = $id_filter > 0 ? "WHERE dpj.penjualan_idpenjualan = $id_filter" : "";

$data = mysqli_query($conn, "
    SELECT dpj.*, b.nama AS nama_barang, s.nama_satuan, pj.created_at AS waktu, u.username AS kasir
    FROM detail_penjualan dpj
    JOIN barang b ON dpj.idbarang = b.idbarang
    JOIN satuan s ON b.idsatuan = s.idsatuan
    JOIN penjualan pj ON dpj.penjualan_idpenjualan = pj.idpenjualan
    JOIN user u ON pj.iduser = u.iduser
    $where
    ORDER BY dpj.iddetail_penjualan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan - POS Inventory</title>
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
            <li><a href="penjualan.php" class="active">Penjualan</a></li>
        </ul>
        <p>Laporan</p>
        <ul>
            <li><a href="kartu_stok.php">Kartu Stok</a></li>
        </ul>
        <p>Akun (<?= htmlspecialchars($_SESSION['username'] ?? ''); ?>)</p>
        <ul>
            <li><a href="logout.php" style="color:#e74c3c; font-weight:bold;" onclick="return confirm('Yakin ingin keluar?')">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-box">
            <h2>Detail Penjualan <?= $id_filter > 0 ? "(#PJL-$id_filter)" : "(Semua)"; ?></h2>
            <p>Rincian item barang terjual per transaksi kasir.</p>
        </div>

        <div class="card-box">
            <div style="margin-bottom:15px;">
                <a href="penjualan.php" style="padding:8px 14px; background:#7f8c8d; color:#fff; border-radius:6px; text-decoration:none; font-size:14px;">&larr; Kembali ke Penjualan</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>#PJL-<?= $r['penjualan_idpenjualan']; ?></td>
                        <td><?= $r['waktu']; ?></td>
                        <td><?= htmlspecialchars($r['kasir']); ?></td>
                        <td><strong><?= htmlspecialchars($r['nama_barang']); ?></strong></td>
                        <td>Rp <?= number_format($r['harga_satuan'], 0, ',', '.'); ?></td>
                        <td><?= $r['jumlah'] . ' ' . htmlspecialchars($r['nama_satuan']); ?></td>
                        <td>Rp <?= number_format($r['subtotal'], 0, ',', '.'); ?></td>
                        <td><span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>