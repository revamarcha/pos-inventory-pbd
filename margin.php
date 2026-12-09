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
    $persen = (float) $_POST['persen'];
    $iduser = (int) $_POST['iduser'];
    mysqli_query($conn, "UPDATE margin_penjualan SET status = 0");
    mysqli_query($conn, "INSERT INTO margin_penjualan (created_at, persen, status, iduser, updated_at) VALUES (NOW(), '$persen', 1, '$iduser', NOW())");
    header("Location: margin.php"); exit;
}

if (isset($_GET['aktifkan'])) {
    $id = (int) $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE margin_penjualan SET status = 0");
    mysqli_query($conn, "UPDATE margin_penjualan SET status = 1, updated_at = NOW() WHERE idmargin_penjualan = $id");
    header("Location: margin.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM margin_penjualan WHERE idmargin_penjualan = $id");
    header("Location: margin.php"); exit;
}

$data  = mysqli_query($conn, "SELECT * FROM view_master_margin");
$users = mysqli_query($conn, "SELECT * FROM user");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Margin - POS Inventory</title>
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
            <li><a href="margin.php" class="active">Data Margin</a></li>
        </ul>
        <p>Transaksi</p>
        <ul>
            <li><a href="pengadaan.php">Pengadaan</a></li>
            <li><a href="penerimaan.php">Penerimaan</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-box">
            <h2>Data Master Margin Penjualan</h2>
            <p></p>
        </div>
        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Persentase Margin (%)</label>
                    <input type="number" step="0.1" name="persen" required>
                </div>
                <div class="form-group">
                    <label>User Pembuat</label>
                    <select name="iduser">
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $u['iduser']; ?>"><?= $u['username']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <button type="submit" name="tambah">+ Tambah Margin</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>ID Margin</th>
                        <th>Persen</th>
                        <th>Status</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['idmargin_penjualan']; ?></td>
                        <td><?= $r['persen']; ?>%</td>
                        <td><strong><?= $r['status'] == 1 ? 'Aktif' : 'Nonaktif'; ?></strong></td>
                        <td><?= $r['username'] ?? '-'; ?></td>
                        <td>
                            <?php if ($r['status'] != 1): ?>
                                <a href="margin.php?aktifkan=<?= $r['idmargin_penjualan']; ?>" style="color:#2980b9; font-weight:bold; text-decoration:none; margin-right:10px;">Aktifkan</a>
                            <?php endif; ?>
                            <a href="margin.php?hapus=<?= $r['idmargin_penjualan']; ?>" class="btn-hapus" onclick="return confirm('Hapus margin ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>