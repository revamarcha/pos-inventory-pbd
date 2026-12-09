<?php
//include 'cek_akses.php';
include 'koneksi.php';
include 'koneksi.php';
if (!isset($conn)) { if (isset($koneksi)) $conn = $koneksi; elseif (isset($con)) $conn = $con; elseif (isset($db)) $conn = $db; }

if (isset($_POST['tambah'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $role = (int) $_POST['idrole'];
    mysqli_query($conn, "INSERT INTO user (username, password, idrole) VALUES ('$user', '$pass', '$role')");
    header("Location: user.php"); exit;
}
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM user WHERE iduser = $id");
    header("Location: user.php"); exit;
}
$data  = mysqli_query($conn, "SELECT * FROM view_master_user");
$roles = mysqli_query($conn, "SELECT * FROM role");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User - POS Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h3>POS-INVENTORY</h3>
        <ul><li><a href="dashboard.php">Dashboard</a></li></ul>
        <p>Data Master</p>
        <ul>
            <li><a href="role.php">Data Role</a></li>
            <li><a href="user.php" class="active">Data User</a></li>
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
        <div class="header-box"><h2>Data Master User</h2><p></p></div>
        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="idrole">
                        <?php while($rl = mysqli_fetch_assoc($roles)): ?>
                            <option value="<?= $rl['idrole']; ?>"><?= $rl['nama_role']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div><button type="submit" name="tambah">+ Tambah User</button></div>
            </form>
        </div>
        <div class="card-box">
            <table>
                <thead><tr><th>ID User</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $r['iduser']; ?></td>
                        <td><?= $r['username']; ?></td>
                        <td><?= $r['nama_role']; ?></td>
                        <td><a href="user.php?hapus=<?= $r['iduser']; ?>" class="btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>