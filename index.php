<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM role");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Role - POS-INVENTORY</title>
    <style>
        :root {
            --coklat-muda:   #d9b99b;
            --coklat-sedang: #b98b6a;
            --coklat-tua:    #5c4033;
            --pink-soft:     #f7c6d0;
            --pink-lembut:   #fde9ee;
            --pink-tua:      #a8506a;
            --latar:         #fff8f5;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--latar);
            color: var(--coklat-tua);
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: var(--coklat-muda);
            color: var(--coklat-tua);
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 0;
            box-shadow: 2px 0 12px rgba(185, 139, 106, 0.25);
            overflow-y: auto;
        }
        .sidebar h2 {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--coklat-tua);
            padding: 0 20px 20px;
            border-bottom: 2px solid var(--pink-soft);
        }
        .sidebar ul {
            list-style: none;
            padding-top: 12px;
        }
        .sidebar ul li a {
            display: block;
            padding: 11px 20px;
            margin: 2px 10px;
            border-radius: 10px;
            color: var(--coklat-tua);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s ease, padding-left 0.2s ease;
        }
        .sidebar ul li a:hover {
            background-color: var(--pink-soft);
            padding-left: 26px;
        }
        .sidebar ul li a.active {
            background-color: var(--pink-soft);
            font-weight: 700;
        }
        .sidebar ul li a:focus-visible {
            outline: 2px solid var(--pink-tua);
            outline-offset: 2px;
        }
        .sidebar .menu-header {
            padding: 18px 20px 6px;
            font-size: 12px;
            font-weight: 700;
            color: #7a5a47;
            letter-spacing: 0.5px;
        }


        .content {
            margin-left: 250px;
            flex: 1;
            padding: 40px;
            min-width: 0;
        }
        .header-title {
            background: linear-gradient(120deg, var(--pink-lembut), #f6e3d3);
            border: 1px solid var(--pink-soft);
            border-radius: 16px;
            padding: 26px 30px;
            margin-bottom: 25px;
        }
        h2.judul {
            font-size: 26px;
            color: var(--pink-tua);
            margin-bottom: 6px;
        }
        .header-title p {
            color: #86685a;
            font-size: 14px;
        }

        .toolbar {
            margin-bottom: 15px;
        }

        
        .btn {
            display: inline-block;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .btn-tambah {
            background-color: var(--coklat-sedang);
            color: #ffffff;
        }
        .btn-tambah:hover {
            background-color: #9c7253;
        }
        .btn-edit {
            padding: 6px 12px;
            background-color: var(--pink-soft);
            color: var(--coklat-tua);
        }
        .btn-edit:hover {
            background-color: #f2aebd;
        }
        .btn-hapus {
            padding: 6px 12px;
            background-color: #ffffff;
            color: var(--pink-tua);
            border: 1px solid var(--pink-tua);
        }
        .btn-hapus:hover {
            background-color: var(--pink-lembut);
        }
        .btn:focus-visible {
            outline: 2px solid var(--pink-tua);
            outline-offset: 2px;
        }

        
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 14px;
            border: 1px solid var(--pink-soft);
            border-bottom: 5px solid var(--coklat-muda);
            box-shadow: 0 4px 12px rgba(185, 139, 106, 0.15);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid var(--pink-lembut);
        }
        th {
            background-color: var(--coklat-muda);
            color: var(--coklat-tua);
            font-weight: 700;
            border-bottom: 3px solid var(--pink-soft);
        }
        tbody tr:nth-child(even) td {
            background-color: #fffafb;
        }
        tbody tr:hover td {
            background-color: var(--pink-lembut);
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        td.kosong {
            text-align: center;
            color: #86685a;
            padding: 25px;
        }

        
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>

    
    <div class="sidebar">
        <h2>POS-INVENTORY</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>

            <li class="menu-header">Data master</li>
            <li><a href="role.php" class="active">Data Role</a></li>
            <li><a href="user.php">Data User</a></li>
            <li><a href="satuan.php">Data Satuan</a></li>
            <li><a href="vendor.php">Data Vendor</a></li>
            <li><a href="barang.php">Data Barang</a></li>
            <li><a href="margin.php">Data Margin</a></li>

            <li class="menu-header">Transaksi &amp; logic</li>
            <li><a href="penjualan.php">Input Penjualan (SP)</a></li>
            <li><a href="function_omset.php">Laporan Omset (Function)</a></li>
            <li><a href="trigger_stok.php">Log Kartu Stok (Trigger)</a></li>

            <li class="menu-header">Laporan</li>
            <li><a href="views.php">15 View Laporan</a></li>
        </ul>
    </div>

    
    <div class="content">
        <div class="header-title">
            <h2 class="judul">Data Master Role</h2>
            <p>Kelola daftar role yang dipakai oleh user sistem POS-INVENTORY.</p>
        </div>

        <div class="toolbar">
            <a href="tambah_role.php" class="btn btn-tambah">+ Tambah Role</a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">ID Role</th>
                        <th style="width: 50%;">Nama Role</th>
                        <th style="width: 35%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query && mysqli_num_rows($query) > 0): ?>
                        <?php while($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $data['idrole']; ?></td>
                            <td><?= htmlspecialchars($data['nama_role']); ?></td>
                            <td>
                                <a href="edit_role.php?id=<?= $data['idrole']; ?>" class="btn btn-edit">Edit</a>
                                <a href="hapus_role.php?id=<?= $data['idrole']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="kosong">Belum ada data role. Klik "+ Tambah Role" untuk menambahkan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>