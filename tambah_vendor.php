<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_vendor = mysqli_real_escape_string($koneksi, $_POST['nama_vendor']);
    $badan_hukum = mysqli_real_escape_string($koneksi, $_POST['badan_hukum']);
    $status      = mysqli_real_escape_string($koneksi, $_POST['status']);

    $ins = mysqli_query($koneksi, "INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES ('$nama_vendor', '$badan_hukum', '$status')");
    if ($ins) {
        header("Location: vendor.php");
        exit;
    } else {
        $error = "Gagal menyimpan vendor: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Vendor - POS-INVENTORY</title>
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
            <li><a href="vendor.php" class="active">Data Vendor</a></li>
            <li><a href="barang.php">Data Barang</a></li>
            <li><a href="margin.php">Data Margin</a></li>
            <li class="menu-header">Transaksi</li>
            <li><a href="pengadaan.php">Pengadaan</a></li>
            <li><a href="penerimaan.php">Penerimaan</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="header-title">
            <h2 class="judul">Tambah Data Vendor</h2>
            <p>Daftarkan supplier / vendor pemasok barang baru.</p>
        </div>
        <div class="card">
            <?php if (!empty($error)) echo "<p style='color:red; margin-bottom:15px;'>$error</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Vendor</label>
                    <input type="text" name="nama_vendor" required placeholder="Contoh: PT Sumber Makmur">
                </div>
                <div class="form-group">
                    <label>Badan Hukum</label>
                    <select name="badan_hukum">
                        <option value="P">PT / Perseroan Terbatas (P)</option>
                        <option value="C">CV / Persekutuan Komanditer (C)</option>
                        <option value="U">UD / Usaha Dagang (U)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <button type="submit" name="simpan" class="btn btn-simpan">Simpan Vendor</button>
                <a href="vendor.php" class="btn btn-batal">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>