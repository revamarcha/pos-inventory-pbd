<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
/** @var mysqli $conn */

$q_margin = mysqli_query($conn, "SELECT * FROM margin_penjualan WHERE status = 1 LIMIT 1");
$margin_aktif = mysqli_fetch_assoc($q_margin);
$idmargin = $margin_aktif['idmargin_penjualan'] ?? 1;
$persen_margin = $margin_aktif['persen'] ?? 0;

$pesan_error = '';
$simulasi_total = null;
$sel_barang = $_POST['idbarang'] ?? '';
$sel_jumlah = $_POST['jumlah'] ?? 1;

if (isset($_POST['simpan_penjualan'])) {
    $iduser   = (int) $_POST['iduser'];
    $idbarang = (int) ($_POST['idbarang'] ?? 0);
    $jumlah   = (int) $_POST['jumlah'];

    $q_brg = mysqli_query($conn, "
        SELECT b.harga, COALESCE(vs.stok_akhir, 0) AS stok_akhir 
        FROM barang b 
        LEFT JOIN view_stok_barang vs ON b.idbarang = vs.idbarang 
        WHERE b.idbarang = $idbarang
    ");
    $brg = mysqli_fetch_assoc($q_brg);
    $harga_satuan = (int) ($brg['harga'] ?? 0);
    $stok_akhir   = (int) ($brg['stok_akhir'] ?? 0);

    if ($idbarang === 0 || $stok_akhir <= 0) {
        $pesan_error = "Transaksi ditolak! Barang belum dipilih atau stok sedang kosong (0).";
    } elseif ($jumlah <= 0 || $jumlah > $stok_akhir) {
        $pesan_error = "Stok tidak mencukupi! Stok tersedia saat ini hanya $stok_akhir unit.";
    } else {
        $subtotal = $harga_satuan * $jumlah;

        mysqli_query($conn, "CALL sp_tambah_penjualan($subtotal, $iduser, $idmargin)");
        while (mysqli_more_results($conn) && mysqli_next_result($conn)) {;}

        $q_last = mysqli_query($conn, "SELECT MAX(idpenjualan) AS id_baru FROM penjualan");
        $idpenjualan = (int) (mysqli_fetch_assoc($q_last)['id_baru'] ?? 0);

        mysqli_query($conn, "INSERT INTO detail_penjualan (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang) 
                             VALUES ($harga_satuan, $jumlah, $subtotal, $idpenjualan, $idbarang)");

        $stok_baru = $stok_akhir - $jumlah;
        mysqli_query($conn, "INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang) 
                             VALUES ('K', 0, $jumlah, $stok_baru, NOW(), $idpenjualan, $idbarang)");

        header("Location: penjualan.php"); exit;
    }
}

if (isset($_POST['cek_total'])) {
    $idbarang = (int) ($_POST['idbarang'] ?? 0);
    $jumlah   = (int) $_POST['jumlah'];
    $q_brg    = mysqli_query($conn, "
        SELECT b.harga, COALESCE(vs.stok_akhir, 0) AS stok_akhir 
        FROM barang b 
        LEFT JOIN view_stok_barang vs ON b.idbarang = vs.idbarang 
        WHERE b.idbarang = $idbarang
    ");
    $brg = mysqli_fetch_assoc($q_brg);
    $harga      = (int) ($brg['harga'] ?? 0);
    $stok_akhir = (int) ($brg['stok_akhir'] ?? 0);

    if ($idbarang === 0 || $stok_akhir <= 0) {
        $pesan_error = "Stok barang kosong (0), tidak dapat melakukan simulasi penjualan.";
    } elseif ($jumlah > $stok_akhir) {
        $pesan_error = "Jumlah beli ($jumlah) melebihi stok tersedia ($stok_akhir).";
    } else {
        $subtotal = $harga * $jumlah;
        $q_sim = mysqli_query($conn, "SELECT f_hitung_total_penjualan($subtotal, $persen_margin) AS total_akhir");
        $simulasi_total = mysqli_fetch_assoc($q_sim)['total_akhir'] ?? 0;
    }
}

$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';
$riwayat   = [];

if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $aw = mysqli_real_escape_string($conn, $tgl_awal);
    $ak = mysqli_real_escape_string($conn, $tgl_akhir);
    $q_lap = mysqli_query($conn, "CALL sp_laporan_penjualan('$aw', '$ak')");
    if ($q_lap) {
        while ($row = mysqli_fetch_assoc($q_lap)) {
            $riwayat[] = $row;
        }
        mysqli_free_result($q_lap);
        while (mysqli_more_results($conn) && mysqli_next_result($conn)) {;}
    }
} else {
    $q_all = mysqli_query($conn, "SELECT * FROM view_penjualan ORDER BY idpenjualan DESC");
    if ($q_all) {
        while ($row = mysqli_fetch_assoc($q_all)) {
            $riwayat[] = $row;
        }
    }
}

$users = mysqli_query($conn, "SELECT * FROM user");

$barangs = mysqli_query($conn, "
    SELECT b.idbarang, b.nama, b.harga, s.nama_satuan, COALESCE(vs.stok_akhir, 0) AS stok_akhir
    FROM barang b
    JOIN satuan s ON b.idsatuan = s.idsatuan
    LEFT JOIN view_stok_barang vs ON b.idbarang = vs.idbarang
    WHERE b.status = 1 AND COALESCE(vs.stok_akhir, 0) > 0
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penjualan - POS Inventory</title>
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
            <h2>Transaksi Penjualan</h2>
            <p>Margin aktif saat ini: <strong><?= $persen_margin; ?>%</strong> + PPN <strong>11%</strong>.</p>
        </div>

        <?php if (!empty($pesan_error)): ?>
            <div style="margin-bottom:15px; padding:12px 16px; background:#fdedec; border-left:4px solid #e74c3c; color:#c0392b; border-radius:6px;">
                <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Kasir</label>
                    <select name="iduser">
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $u['iduser']; ?>" <?= ($_SESSION['iduser'] ?? 0) == $u['iduser'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($u['username']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pilih Barang (Tersedia Stok)</label>
                    <select name="idbarang" required>
                        <?php if (mysqli_num_rows($barangs) > 0): ?>
                            <?php while($b = mysqli_fetch_assoc($barangs)): ?>
                                <option value="<?= $b['idbarang']; ?>" <?= $sel_barang == $b['idbarang'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($b['nama']); ?> - Rp <?= number_format($b['harga'], 0, ',', '.'); ?> (Stok: <?= $b['stok_akhir']; ?> <?= htmlspecialchars($b['nama_satuan']); ?>)
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="">-- Tidak ada barang yang memiliki stok --</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Beli</label>
                    <input type="number" name="jumlah" min="1" value="<?= $sel_jumlah; ?>" required>
                </div>
                <div style="display:flex; gap:10px; align-items:flex-end;">
                    <button type="submit" name="cek_total" style="background:#f39c12;">Cek Total</button>
                    <button type="submit" name="simpan_penjualan">+ Simpan Penjualan</button>
                </div>
            </form>

            <?php if ($simulasi_total !== null): ?>
                <div style="margin-top:15px; padding:12px 16px; background:#ebf5fb; border-left:4px solid #2980b9; border-radius:6px;">
                    Estimasi Total Akhir (termasuk Margin <?= $persen_margin; ?>% & PPN 11%): 
                    <strong>Rp <?= number_format($simulasi_total, 0, ',', '.'); ?></strong>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-box">
            <form method="GET" style="display:flex; gap:12px; align-items:flex-end; margin-bottom:20px; flex-wrap:wrap;">
                <div class="form-group" style="margin:0;">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>" required>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>" required>
                </div>
                <button type="submit">Filter Laporan</button>
                <?php if (!empty($tgl_awal)): ?>
                    <a href="penjualan.php" style="padding:10px 14px; background:#95a5a6; color:#fff; border-radius:6px; text-decoration:none; font-size:14px;">Reset</a>
                <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Waktu Transaksi</th>
                        <th>Kasir</th>
                        <th>Item Terjual</th>
                        <th>Subtotal (+Margin)</th>
                        <th>PPN (11%)</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($riwayat) > 0): ?>
                        <?php foreach($riwayat as $r): ?>
                        <?php
                            $idpj = $r['idpenjualan'];
                            $q_det = mysqli_query($conn, "SELECT * FROM view_detail_penjualan WHERE penjualan_idpenjualan = $idpj");
                            $item_str = "-";
                            if ($d = mysqli_fetch_assoc($q_det)) {
                                $item_str = $d['nama_barang'] . " (" . $d['jumlah'] . ")";
                            }
                        ?>
                        <tr>
                            <td>#PJL-<?= $idpj; ?></td>
                            <td><?= $r['created_at']; ?></td>
                            <td><?= htmlspecialchars($r['username']); ?></td>
                            <td><?= htmlspecialchars($item_str); ?></td>
                            <td>Rp <?= number_format($r['subtotal_nilai'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($r['ppn'], 0, ',', '.'); ?></td>
                            <td><strong>Rp <?= number_format($r['total_nilai'], 0, ',', '.'); ?></strong></td>
                            <td><span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai</span></td>
                            <td>
                                <a href="detail_penjualan.php?id=<?= $idpj; ?>" style="color:#2980b9; font-weight:bold; text-decoration:none;">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" style="text-align:center;">Tidak ada data penjualan pada rentang tanggal tersebut.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>