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
    $nama = mysqli_real_escape_string($conn, $_POST['nama_vendor']);
    $bh   = mysqli_real_escape_string($conn, $_POST['badan_hukum']);
    mysqli_query($conn, "INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES ('$nama', '$bh', 'A')");
    header("Location: vendor.php"); exit;
}

if (isset($_GET['aktifkan'])) {
    $id = (int) $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE vendor SET status = 'A' WHERE idvendor = $id");
    header("Location: vendor.php"); exit;
}

if (isset($_GET['nonaktifkan'])) {
    $id = (int) $_GET['nonaktifkan'];
    mysqli_query($conn, "UPDATE vendor SET status = 'N' WHERE idvendor = $id");
    header("Location: vendor.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM vendor WHERE idvendor = $id");
    header("Location: vendor.php"); exit;
}

$data = mysqli_query($conn, "SELECT * FROM view_master_vendor");
if (!$data || mysqli_num_rows($data) == 0) {
    $data = mysqli_query($conn, "SELECT * FROM vendor");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Vendor - POS Inventory</title>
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
            <li><a href="vendor.php" class="active">Data Vendor</a></li>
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
            <h2>Data Master Vendor</h2>
            <p></p>
        </div>
        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Nama Vendor</label>
                    <input type="text" name="nama_vendor" required>
                </div>
                <div class="form-group">
                    <label>Badan Hukum</label>
                    <select name="badan_hukum">
                        <option value="Y">Badan Hukum</option>
                        <option value="N">Non Badan Hukum</option>
                    </select>
                </div>
                <div>
                    <button type="submit" name="tambah">+ Tambah Vendor</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>ID Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['idvendor']; ?></td>
                        <td><?= $r['nama_vendor']; ?></td>
                        <td><?= $r['badan_hukum'] == 'Y' ? 'Badan Hukum' : ($r['badan_hukum'] == 'N' ? 'Non Badan Hukum' : $r['badan_hukum']); ?></td>
                        <td><strong><?= $r['status'] == 'A' ? 'Aktif' : 'Nonaktif'; ?></strong></td>
                        <td>
                            <?php if ($r['status'] == 'A'): ?>
                                <a href="vendor.php?nonaktifkan=<?= $r['idvendor']; ?>" style="color:#e67e22; font-weight:bold; text-decoration:none; margin-right:10px;">Nonaktifkan</a>
                            <?php else: ?>
                                <a href="vendor.php?aktifkan=<?= $r['idvendor']; ?>" style="color:#2980b9; font-weight:bold; text-decoration:none; margin-right:10px;">Aktifkan</a>
                            <?php endif; ?>
                            <a href="vendor.php?hapus=<?= $r['idvendor']; ?>" class="btn-hapus" onclick="return confirm('Hapus vendor ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>