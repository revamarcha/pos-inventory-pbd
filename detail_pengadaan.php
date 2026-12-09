<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
/** @var mysqli $conn */

$id_filter = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$where = $id_filter > 0 ? "WHERE dp.idpengadaan = $id_filter" : "";

$data = mysqli_query($conn, "
    SELECT dp.*, b.nama AS nama_barang, s.nama_satuan, p.timestamp AS waktu, v.nama_vendor,
           (SELECT COUNT(*) FROM penerimaan pr WHERE pr.idpengadaan = dp.idpengadaan) AS jml_terima
    FROM detail_pengadaan dp
    JOIN barang b ON dp.idbarang = b.idbarang
    JOIN satuan s ON b.idsatuan = s.idsatuan
    JOIN pengadaan p ON dp.idpengadaan = p.idpengadaan
    JOIN vendor v ON p.vendor_idvendor = v.idvendor
    $where
    ORDER BY dp.iddetail_pengadaan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengadaan - POS Inventory</title>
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
            <li><a href="pengadaan.php" class="active">Pengadaan</a></li>
            <li><a href="penerimaan.php">Penerimaan</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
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
            <h2>Detail Pengadaan Barang <?= $id_filter > 0 ? "(#PGD-$id_filter)" : "(Semua)"; ?></h2>
            <p>Rincian item pengadaan ke vendor beserta status penerimaannya di gudang.</p>
        </div>

        <div class="card-box">
            <div style="margin-bottom:15px;">
                <a href="pengadaan.php" style="padding:8px 14px; background:#7f8c8d; color:#fff; border-radius:6px; text-decoration:none; font-size:14px;">&larr; Kembali ke Pengadaan</a>
                <?php if ($id_filter > 0): ?>
                    <a href="detail_pengadaan.php" style="padding:8px 14px; background:#2980b9; color:#fff; border-radius:6px; text-decoration:none; font-size:14px; margin-left:8px;">Tampilkan Semua Detail</a>
                <?php endif; ?>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Pengadaan</th>
                        <th>Waktu</th>
                        <th>Vendor</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Status Proses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>#PGD-<?= $r['idpengadaan']; ?></td>
                        <td><?= $r['waktu']; ?></td>
                        <td><?= htmlspecialchars($r['nama_vendor']); ?></td>
                        <td><strong><?= htmlspecialchars($r['nama_barang']); ?></strong></td>
                        <td>Rp <?= number_format($r['harga_satuan'], 0, ',', '.'); ?></td>
                        <td><?= $r['jumlah'] . ' ' . htmlspecialchars($r['nama_satuan']); ?></td>
                        <td>Rp <?= number_format($r['sub_total'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if ($r['jml_terima'] > 0): ?>
                                <span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai (Diterima)</span>
                            <?php else: ?>
                                <span style="background:#fcf3cf; color:#b7950b; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Dalam Proses</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>