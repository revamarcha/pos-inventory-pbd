<?php

//include 'cek_akses.php';
include 'koneksi.php';
/** @var mysqli $conn */

// Tambah Pengadaan Baru
if (isset($_POST['tambah'])) {
    $idvendor = (int) $_POST['vendor_idvendor'];
    $iduser   = (int) $_POST['user_iduser'];
    $idbarang = (int) $_POST['idbarang'];
    $jumlah   = (int) $_POST['jumlah'];

    $q_brg = mysqli_query($conn, "SELECT harga FROM barang WHERE idbarang = $idbarang");
    $harga = (int) (mysqli_fetch_assoc($q_brg)['harga'] ?? 0);

    $subtotal = $harga * $jumlah;
    $ppn      = round($subtotal * 0.12);
    $total    = $subtotal + $ppn;

    mysqli_query($conn, "INSERT INTO pengadaan (timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai) 
                         VALUES (NOW(), $iduser, 'P', $idvendor, $subtotal, $ppn, $total)");
    $idpengadaan = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO detail_pengadaan (harga_satuan, jumlah, sub_total, idbarang, idpengadaan) 
                         VALUES ($harga, $jumlah, $subtotal, $idbarang, $idpengadaan)");

    header("Location: pengadaan.php"); exit;
}

// Hapus Pengadaan
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM detail_pengadaan WHERE idpengadaan = $id");
    mysqli_query($conn, "DELETE FROM pengadaan WHERE idpengadaan = $id");
    header("Location: pengadaan.php"); exit;
}

$vendors = mysqli_query($conn, "SELECT * FROM vendor WHERE status IN ('A', '1', 1)");
$users   = mysqli_query($conn, "SELECT * FROM user");
$barangs = mysqli_query($conn, "SELECT b.idbarang, b.nama, b.harga, s.nama_satuan FROM barang b JOIN satuan s ON b.idsatuan = s.idsatuan WHERE b.status IN ('A', '1', 1)");

$list_barang = [];
while ($b = mysqli_fetch_assoc($barangs)) {
    $list_barang[] = $b;
}

// Pemetaan riwayat barang per vendor dari tabel pengadaan & detail_pengadaan
$map_vendor_barang = [];
$q_map = mysqli_query($conn, "
    SELECT DISTINCT p.vendor_idvendor, dp.idbarang 
    FROM pengadaan p 
    JOIN detail_pengadaan dp ON p.idpengadaan = dp.idpengadaan
");
while ($m = mysqli_fetch_assoc($q_map)) {
    $vid = (int) $m['vendor_idvendor'];
    $bid = (int) $m['idbarang'];
    $map_vendor_barang[$vid][] = $bid;
}

$data = mysqli_query($conn, "SELECT * FROM view_pengadaan ORDER BY idpengadaan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengadaan - POS Inventory</title>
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
            <h2>Transaksi Pengadaan Barang</h2>
            <p>Pemesanan stok barang ke vendor (PPN/Biaya Pengadaan 12%).</p>
        </div>

        <div class="card-box">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Vendor (Aktif)</label>
                    <select name="vendor_idvendor" id="selectVendor" onchange="filterBarang()" required>
                        <?php while($v = mysqli_fetch_assoc($vendors)): ?>
                            <option value="<?= $v['idvendor']; ?>"><?= htmlspecialchars($v['nama_vendor']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Petugas</label>
                    <select name="user_iduser">
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $u['iduser']; ?>" <?= ($_SESSION['iduser'] ?? 0) == $u['iduser'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($u['username']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pilih Barang</label>
                    <select name="idbarang" id="selectBarang" required></select>
                </div>
                <div class="form-group">
                    <label>Jumlah Pesan</label>
                    <input type="number" name="jumlah" min="1" placeholder="Contoh: 10" required>
                </div>
                <div>
                    <button type="submit" name="tambah">+ Tambah Pengadaan</button>
                </div>
            </form>
        </div>

        <div class="card-box">
            <h3>Daftar Pengadaan</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Waktu</th>
                        <th>Vendor</th>
                        <th>Petugas</th>
                        <th>Barang & Jumlah</th>
                        <th>Subtotal</th>
                        <th>PPN / Margin (12%)</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($data)): ?>
                    <?php
                        $idpgd = $r['idpengadaan'];
                        $q_det = mysqli_query($conn, "SELECT * FROM view_detail_pengadaan WHERE idpengadaan = $idpgd");
                        $item_str = "-";
                        if ($d = mysqli_fetch_assoc($q_det)) {
                            $item_str = $d['nama_barang'] . " (" . $d['jumlah'] . ")";
                        }

                        $cek_terima = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM penerimaan WHERE idpengadaan = $idpgd");
                        $sudah_diterima = (mysqli_fetch_assoc($cek_terima)['jml'] ?? 0) > 0;
                    ?>
                    <tr>
                        <td>#PGD-<?= $idpgd; ?></td>
                        <td><?= $r['timestamp']; ?></td>
                        <td><?= htmlspecialchars($r['nama_vendor']); ?></td>
                        <td><?= htmlspecialchars($r['username']); ?></td>
                        <td><?= htmlspecialchars($item_str); ?></td>
                        <td>Rp <?= number_format($r['subtotal_nilai'], 0, ',', '.'); ?></td>
                        <td>Rp <?= number_format($r['ppn'], 0, ',', '.'); ?></td>
                        <td><strong>Rp <?= number_format($r['total_nilai'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <?php if ($sudah_diterima): ?>
                                <span style="background:#d4efdf; color:#1e8449; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Selesai</span>
                            <?php else: ?>
                                <span style="background:#fcf3cf; color:#b7950b; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:bold;">Dalam Proses</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="detail_pengadaan.php?id=<?= $idpgd; ?>" style="color:#2980b9; font-weight:bold; text-decoration:none; margin-right:10px;">Detail</a>
                            <a href="pengadaan.php?hapus=<?= $idpgd; ?>" class="btn-hapus" onclick="return confirm('Hapus pengadaan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const semuaBarang = <?= json_encode($list_barang); ?>;
        const mapVendorBarang = <?= json_encode($map_vendor_barang); ?>;

        function filterBarang() {
            const idVendor = document.getElementById('selectVendor').value;
            const selectBarang = document.getElementById('selectBarang');
            selectBarang.innerHTML = '';

            const barangVendor = mapVendorBarang[idVendor] || [];
            let daftarTampil = semuaBarang;

            if (barangVendor.length > 0) {
                daftarTampil = semuaBarang.filter(b => barangVendor.includes(Number(b.idbarang)));
            }

            daftarTampil.forEach(b => {
                const opt = document.createElement('option');
                opt.value = b.idbarang;
                opt.textContent = `${b.nama} (Rp ${Number(b.harga).toLocaleString('id-ID')})`;
                selectBarang.appendChild(opt);
            });
        }

        window.onload = filterBarang;
    </script>
</body>
</html>