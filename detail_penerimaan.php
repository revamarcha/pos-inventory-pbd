<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
/** @var mysqli $conn */

$id_filter = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$where = $id_filter > 0 ? "WHERE dpr.idpenerimaan = $id_filter" : "";

$data = mysqli_query($conn, "
    SELECT dpr.*, b.nama AS nama_barang, s.nama_satuan, pr.created_at AS waktu, pr.idpengadaan
    FROM detail_penerimaan dpr
    JOIN barang b ON dpr.barang_idbarang = b.idbarang
    JOIN satuan s ON b.idsatuan = s.idsatuan
    JOIN penerimaan pr ON dpr.idpenerimaan = pr.idpenerimaan
    $where
    ORDER BY dpr.iddetail_penerimaan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penerimaan - POS Inventory</title>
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
            <li><a href="penerimaan.php" class="active">Penerimaan</a></li>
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
            <h2>Detail Penerimaan Gudang <?= $id_filter > 0 ? "(#PNM-$id_filter)" : "(Semua)"; ?></h2>
            <p>Rincian barang masuk gudang yang tercatat otomatis ke Kartu Stok.</p>
        </div>

        <div class="card-box">
            <div style="margin-bottom:15px;">
                <a href="penerimaan.php" style="padding:8px 14px; background:#7f8c8d; color:#fff; border-radius:6px; text-decoration:none; font-size:14px;">&larr; Kembali ke Penerimaan</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Ref. Pengadaan</th>
                        <th>Waktu Terima</th>
                        <th>Nama Barang</th>
                        <th>Harga Terima</th>
                        <th>Jumlah Terima</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td>#PNM-<?= $r['idpenerimaan']; ?></td>
                        <td>#PGD-<?= $r['idpengadaan']; ?></td>
                        <td><?= $r['waktu']; ?></td>
                        <td><strong><?= htmlspecialchars($r['nama_barang']); ?></strong></td>
                        <td>Rp <?= number_format($r['harga_satuan_terima'], 0, ',', '.'); ?></td>
                        <td><?= $r['jumlah_terima'] . ' ' . htmlspecialchars($r['nama_satuan']); ?></td>
                        <td>Rp <?= number_format($r['sub_total_terima'], 0, ',', '.'); ?></td>
                        <td><span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>