<?php
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
$q_data = mysqli_query($koneksi, "SELECT * FROM barang WHERE idbarang = $id");
$data = mysqli_fetch_assoc($q_data);

if (!$data) {
    header("Location: barang.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $idsatuan = (int) $_POST['idsatuan'];
    $harga    = (int) $_POST['harga'];
    $jenis    = mysqli_real_escape_string($koneksi, $_POST['jenis']);

    $upd = mysqli_query($koneksi, "UPDATE barang SET nama = '$nama', idsatuan = '$idsatuan', harga = '$harga', jenis = '$jenis' WHERE idbarang = $id");
    if ($upd) {
        header("Location: barang.php");
        exit;
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}

$satuan = mysqli_query($koneksi, "SELECT * FROM satuan WHERE status = 1");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - POS-INVENTORY</title>
    <style>
        :root {
            --coklat-muda: #d9b99b; --coklat-sedang: #b98b6a; --coklat-tua: #5c4033;
            --pink-soft: #f7c6d0; --pink-lembut: #fde9ee; --pink-tua: #a8506a; --latar: #fff8f5;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; min-height: 100vh; background-color: var(--latar); color: var(--coklat-tua); }
        .sidebar { width: 250px; height: 100vh; background-color: var(--coklat-muda); position: fixed; padding: 20px 0; }
        .sidebar h2 { text-align: center; font-size: 20px; padding: 0 20px 20px; border-bottom: 2px solid var(--pink-soft); }
        .sidebar ul { list-style: none; padding-top: 12px; }
        .sidebar ul li a { display: block; padding: 11px 20px; margin: 2px 10px; border-radius: 10px; color: var(--coklat-tua); text-decoration: none; font-size: 14px; font-weight: 500; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background-color: var(--pink-soft); font-weight: 700; }
        .sidebar .menu-header { padding: 18px 20px 6px; font-size: 12px; font-weight: 700; color: #7a5a47; }
        .content { margin-left: 250px; flex: 1; padding: 40px; }
        .header-title { background: linear-gradient(120deg, var(--pink-lembut), #f6e3d3); border: 1px solid var(--pink-soft); border-radius: 16px; padding: 26px 30px; margin-bottom: 25px; }
        h2.judul { font-size: 26px; color: var(--pink-tua); margin-bottom: 6px; }
        .card { background: #ffffff; padding: 28px; border-radius: 14px; border: 1px solid var(--pink-soft); max-width: 600px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid var(--coklat-muda); border-radius: 8px; font-size: 14px; }
        .btn { padding: 10px 18px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; cursor: pointer; display: inline-block; }
        .btn-simpan { background-color: var(--coklat-sedang); color: #fff; }
        .btn-batal { background-color: var(--pink-lembut); color: var(--pink-tua); border: 1px solid var(--pink-soft); margin-left: 8px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>POS-INVENTORY</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li class="menu-header">Data master</li>
            <li><a href="role.php">Data Role</a></li>
            <li><a href="user.php">Data User</a></li>
            <li><a href="satuan.php">Data Satuan</a></li>
            <li><a href="vendor.php">Data Vendor</a></li>
            <li><a href="barang.php" class="active">Data Barang</a></li>
            <li><a href="margin.php">Data Margin</a></li>
            <li class="menu-header">Transaksi</li>
            <li><a href="pengadaan.php">Pengadaan</a></li>
            <li><a href="penerimaan.php">Penerimaan</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-title">
            <h2 class="judul">Edit Data Barang</h2>
            <p>Perbarui rincian data barang yang dipilih.</p>
        </div>
        <div class="card">
            <?php if (!empty($error)) echo "<p style='color:red; margin-bottom:15px;'>$error</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Barang</label>
                    <select name="jenis">
                        <option value="B" <?= ($data['jenis'] ?? '') == 'B' ? 'selected' : ''; ?>>Barang Dagang (B)</option>
                        <option value="J" <?= ($data['jenis'] ?? '') == 'J' ? 'selected' : ''; ?>>Jasa / Lainnya (J)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <select name="idsatuan" required>
                        <?php while($s = mysqli_fetch_assoc($satuan)): ?>
                            <option value="<?= $s['idsatuan']; ?>" <?= $s['idsatuan'] == $data['idsatuan'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($s['nama_satuan']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga Pokok (Rp)</label>
                    <input type="number" name="harga" value="<?= (int) ($data['harga'] ?? 0); ?>" min="0" required>
                </div>
                <button type="submit" name="update" class="btn btn-simpan">Simpan Perubahan</button>
                <a href="barang.php" class="btn btn-batal">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>