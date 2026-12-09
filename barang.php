<?php
//include 'cek_akses.php';
include 'koneksi.php';
include 'koneksi.php';
if (!isset($conn)) {
    if (isset($koneksi)) { $conn = $koneksi; }
    elseif (isset($con)) { $conn = $con; }
    elseif (isset($db)) { $conn = $db; }
}

if (isset($_POST['tambah'])) {
    $jenis    = mysqli_real_escape_string($conn, $_POST['jenis']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $satuan   = (int) $_POST['idsatuan'];
    $idvendor = (int) $_POST['idvendor'];
    $harga    = (int) $_POST['harga'];

    mysqli_query($conn, "INSERT INTO barang (jenis, nama, idsatuan, idvendor, status, harga) VALUES ('$jenis', '$nama', '$satuan', '$idvendor', 1, '$harga')");
    header("Location: barang.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE idbarang = $id");
    header("Location: barang.php"); exit;
}

$data    = mysqli_query($conn, "SELECT * FROM view_master_barang");
$satuan  = mysqli_query($conn, "SELECT * FROM satuan WHERE status = 1");
$vendors = mysqli_query($conn, "SELECT * FROM vendor WHERE status = 'A'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - POS Inventory</title>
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
            <li><a href="barang.php" class="active">Data Barang</a></li>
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
            <h2>Data Master Barang</h2>
            <p>Kelola katalog produk, supplier vendor, dan harga barang.</p>
        </div>
        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Vendor Pemasok</label>
                    <select name="idvendor" required>
                        <?php while($v = mysqli_fetch_assoc($vendors)): ?>
                            <option value="<?= $v['idvendor']; ?>"><?= $v['nama_vendor']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jenis Barang</label>
                    <select name="jenis">
                        <option value="A">Sembako</option>
                        <option value="B">ATK</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <select name="idsatuan">
                        <?php while($s = mysqli_fetch_assoc($satuan)): ?>
                            <option value="<?= $s['idsatuan']; ?>"><?= $s['nama_satuan']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="100" required>
                </div>
                <div>
                    <button type="submit" name="tambah">+ Tambah Barang</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vendor</th>
                        <th>Jenis</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['idbarang']; ?></td>
                        <td><?= $r['nama_vendor'] ?? '-'; ?></td>
                        <td><?= $r['jenis'] == 'A' ? 'Sembako' : ($r['jenis'] == 'B' ? 'ATK' : $r['jenis']); ?></td>
                        <td><?= $r['nama_barang'] ?? '-'; ?></td>
                        <td><?= $r['nama_satuan']; ?></td>
                        <td>Rp <?= number_format($r['harga'], 0, ',', '.'); ?></td>
                        <td><a href="barang.php?hapus=<?= $r['idbarang']; ?>" class="btn-hapus" onclick="return confirm('Hapus barang ini?')">Hapus</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>