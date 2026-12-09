<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
/** @var mysqli $conn */

if (isset($_POST['simpan_penerimaan'])) {
    $idpengadaan   = (int) $_POST['idpengadaan'];
    $iduser        = (int) $_POST['iduser'];
    $jumlah_terima = (int) $_POST['jumlah_terima'];

    $q_dp = mysqli_query($conn, "SELECT * FROM detail_pengadaan WHERE idpengadaan = $idpengadaan LIMIT 1");
    $dp = mysqli_fetch_assoc($q_dp);
    $idbarang     = (int) ($dp['idbarang'] ?? 0);
    $harga_satuan = (int) ($dp['harga_satuan'] ?? 0);
    $subtotal     = $harga_satuan * $jumlah_terima;

    mysqli_query($conn, "INSERT INTO penerimaan (created_at, status, idpengadaan, iduser) VALUES (NOW(), 'S', $idpengadaan, $iduser)");
    $idpenerimaan = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima) 
                         VALUES ($idpenerimaan, $idbarang, $jumlah_terima, $harga_satuan, $subtotal)");

    mysqli_query($conn, "UPDATE pengadaan SET status = 'S' WHERE idpengadaan = $idpengadaan");

    header("Location: penerimaan.php"); exit;
}

$pengadaans = mysqli_query($conn, "
    SELECT p.idpengadaan, v.nama_vendor, dp.jumlah, b.nama AS nama_barang
    FROM pengadaan p
    JOIN vendor v ON p.vendor_idvendor = v.idvendor
    JOIN detail_pengadaan dp ON p.idpengadaan = dp.idpengadaan
    JOIN barang b ON dp.idbarang = b.idbarang
    WHERE p.idpengadaan NOT IN (SELECT idpengadaan FROM penerimaan)
    ORDER BY p.idpengadaan DESC
");

$users = mysqli_query($conn, "SELECT * FROM user");
$data  = mysqli_query($conn, "SELECT * FROM view_penerimaan ORDER BY idpenerimaan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penerimaan Barang - POS Inventory</title>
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
            <h2>Penerimaan Barang Gudang</h2>
            <p>Konfirmasi barang datang dari pengadaan (otomatis menambah stok via Trigger).</p>
        </div>

        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Pilih ID Pengadaan (Dalam Proses)</label>
                    <select name="idpengadaan" required>
                        <?php if (mysqli_num_rows($pengadaans) > 0): ?>
                            <?php while($pg = mysqli_fetch_assoc($pengadaans)): ?>
                                <option value="<?= $pg['idpengadaan']; ?>">
                                    #PGD-<?= $pg['idpengadaan']; ?> - <?= htmlspecialchars($pg['nama_vendor']); ?> | <?= htmlspecialchars($pg['nama_barang']); ?> (Pesan: <?= $pg['jumlah']; ?>)
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="">-- Semua pengadaan sudah selesai diterima --</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Petugas Gudang</label>
                    <select name="iduser">
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $u['iduser']; ?>" <?= ($_SESSION['iduser'] ?? 0) == $u['iduser'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($u['username']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Diterima</label>
                    <input type="number" name="jumlah_terima" min="1" required>
                </div>
                <div>
                    <button type="submit" name="simpan_penerimaan">+ Konfirmasi Terima Barang</button>
                </div>
            </form>
        </div>

        <div class="card-box">
            <h3>Riwayat Penerimaan Gudang</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Waktu Terima</th>
                        <th>Ref. Pengadaan</th>
                        <th>Petugas</th>
                        <th>Barang & Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <?php
                        $idpnm = $r['idpenerimaan'];
                        $q_det = mysqli_query($conn, "
                            SELECT dpr.jumlah_terima, b.nama 
                            FROM detail_penerimaan dpr 
                            JOIN barang b ON dpr.barang_idbarang = b.idbarang 
                            WHERE dpr.idpenerimaan = $idpnm
                        ");
                        $item_str = "-";
                        if ($d = mysqli_fetch_assoc($q_det)) {
                            $item_str = $d['nama'] . " (+" . $d['jumlah_terima'] . ")";
                        }
                    ?>
                    <tr>
                        <td>#PNM-<?= $idpnm; ?></td>
                        <td><?= $r['created_at']; ?></td>
                        <td>#PGD-<?= $r['idpengadaan']; ?></td>
                        <td><?= htmlspecialchars($r['username']); ?></td>
                        <td><strong><?= htmlspecialchars($item_str); ?></strong></td>
                        <td><span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai</span></td>
                        <td>
                            <a href="detail_penerimaan.php?id=<?= $idpnm; ?>" style="color:#2980b9; font-weight:bold; text-decoration:none;">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>