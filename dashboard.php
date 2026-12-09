<?php
//include 'cek_akses.php';
include 'koneksi.php';
include 'koneksi.php';
if (!isset($conn)) {
    if (isset($koneksi)) { $conn = $koneksi; }
    elseif (isset($con)) { $conn = $con; }
    elseif (isset($db)) { $conn = $db; }
}

$jml_barang     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang"))['total'] ?? 0;
$jml_vendor     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM vendor"))['total'] ?? 0;
$jml_pengadaan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengadaan"))['total'] ?? 0;
$jml_penerimaan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM penerimaan"))['total'] ?? 0;
$jml_penjualan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM penjualan"))['total'] ?? 0;
$omset_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT f_omset_harian(CURDATE()) AS omset"))['omset'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - POS Inventory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dash-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .dash-card {
            background: #ffffff;
            padding: 22px 24px;
            border-radius: 10px;
            border-top: 4px solid #2980b9;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .dash-card p {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        .dash-card h3 {
            margin: 0;
            font-size: 26px;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>POS-INVENTORY</h3>
        <ul><li><a href="dashboard.php" class="active">Dashboard</a></li></ul>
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
            <li><a href="kartu_stok.php">Kartu Stok</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-box">
            <h2>Dashboard</h2>
            <p></p>
        </div>

        <div class="dash-grid">
            <div class="dash-card">
                <p>Total Barang</p>
                <h3><?= $jml_barang; ?></h3>
            </div>
            <div class="dash-card">
                <p>Total Vendor</p>
                <h3><?= $jml_vendor; ?></h3>
            </div>
            <div class="dash-card">
                <p>Transaksi Pengadaan</p>
                <h3><?= $jml_pengadaan; ?></h3>
            </div>
            <div class="dash-card">
                <p>Transaksi Penerimaan</p>
                <h3><?= $jml_penerimaan; ?></h3>
            </div>
            <div class="dash-card">
                <p>Transaksi Penjualan</p>
                <h3><?= $jml_penjualan; ?></h3>
            </div>
            <div class="dash-card">
                <p>Omset Hari Ini</p>
                <h3>Rp <?= number_format($omset_hari_ini, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
</body>
</html>