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
    $nama = mysqli_real_escape_string($conn, $_POST['nama_role']);
    mysqli_query($conn, "INSERT INTO role (nama_role, status) VALUES ('$nama', 1)");
    header("Location: role.php"); exit;
}

if (isset($_GET['aktifkan'])) {
    $id = (int) $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE role SET status = 1 WHERE idrole = $id");
    header("Location: role.php"); exit;
}

if (isset($_GET['nonaktifkan'])) {
    $id = (int) $_GET['nonaktifkan'];
    mysqli_query($conn, "UPDATE role SET status = 0 WHERE idrole = $id");
    header("Location: role.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM role WHERE idrole = $id");
    header("Location: role.php"); exit;
}

$data = mysqli_query($conn, "SELECT * FROM role ORDER BY idrole ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Role - POS Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h3>POS-INVENTORY</h3>
        <ul><li><a href="dashboard.php">Dashboard</a></li></ul>
        <p>Data Master</p>
        <ul>
            <li><a href="role.php" class="active">Data Role</a></li>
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
            <h2>Data Master Role</h2>
            <p>Kelola hak akses peran pengguna dan status keaktifannya.</p>
        </div>

        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Nama Role</label>
                    <input type="text" name="nama_role" required>
                </div>
                <div>
                    <button type="submit" name="tambah">+ Tambah Role</button>
                </div>
            </form>
        </div>

        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>ID Role</th>
                        <th>Nama Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['idrole']; ?></td>
                        <td><?= htmlspecialchars($r['nama_role']); ?></td>
                        <td><strong><?= $r['status'] == 1 ? 'Aktif' : 'Nonaktif'; ?></strong></td>
                        <td>
                            <?php if ($r['status'] == 1): ?>
                                <a href="role.php?nonaktifkan=<?= $r['idrole']; ?>" style="color:#e67e22; font-weight:bold; text-decoration:none; margin-right:10px;">Nonaktifkan</a>
                            <?php else: ?>
                                <a href="role.php?aktifkan=<?= $r['idrole']; ?>" style="color:#27ae60; font-weight:bold; text-decoration:none; margin-right:10px;">Aktifkan</a>
                            <?php endif; ?>
                            <a href="role.php?hapus=<?= $r['idrole']; ?>" class="btn-hapus" onclick="return confirm('Hapus role ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>