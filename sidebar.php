<?php
$role_aktif = strtolower(trim($_SESSION['nama_role'] ?? ''));
$is_super   = (strpos($role_aktif, 'super') !== false);
$is_gudang  = $is_super || (strpos($role_aktif, 'admin') !== false) || (strpos($role_aktif, 'gudang') !== false);
$is_kasir   = $is_super || (strpos($role_aktif, 'kasir') !== false);
$hal_aktif  = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <h3>POS-INVENTORY</h3>
    <ul>
        <li><a href="dashboard.php" class="<?= $hal_aktif == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
    </ul>

    <?php if ($is_super): ?>
        <p>Data Master</p>
        <ul>
            <li><a href="role.php" class="<?= $hal_aktif == 'role.php' ? 'active' : ''; ?>">Data Role</a></li>
            <li><a href="user.php" class="<?= $hal_aktif == 'user.php' ? 'active' : ''; ?>">Data User</a></li>
            <li><a href="satuan.php" class="<?= $hal_aktif == 'satuan.php' ? 'active' : ''; ?>">Data Satuan</a></li>
            <li><a href="vendor.php" class="<?= $hal_aktif == 'vendor.php' ? 'active' : ''; ?>">Data Vendor</a></li>
            <li><a href="barang.php" class="<?= $hal_aktif == 'barang.php' ? 'active' : ''; ?>">Data Barang</a></li>
            <li><a href="margin.php" class="<?= $hal_aktif == 'margin.php' ? 'active' : ''; ?>">Data Margin</a></li>
        </ul>
    <?php endif; ?>

    <p>Transaksi</p>
    <ul>
        <?php if ($is_gudang): ?>
            <li><a href="pengadaan.php" class="<?= in_array($hal_aktif, ['pengadaan.php', 'detail_pengadaan.php']) ? 'active' : ''; ?>">Pengadaan</a></li>
            <li><a href="penerimaan.php" class="<?= $hal_aktif == 'penerimaan.php' ? 'active' : ''; ?>">Penerimaan</a></li>
        <?php endif; ?>
        <?php if ($is_kasir): ?>
            <li><a href="penjualan.php" class="<?= $hal_aktif == 'penjualan.php' ? 'active' : ''; ?>">Penjualan</a></li>
        <?php endif; ?>
    </ul>

    <p>Laporan</p>
    <ul>
        <li><a href="kartu_stok.php" class="<?= $hal_aktif == 'kartu_stok.php' ? 'active' : ''; ?>">Kartu Stok</a></li>
    </ul>

    <p>Akun (<?= htmlspecialchars($_SESSION['username'] ?? ''); ?> - <?= htmlspecialchars($_SESSION['nama_role'] ?? ''); ?>)</p>
    <ul>
        <li><a href="logout.php" style="color:#e74c3c; font-weight:bold;" onclick="return confirm('Yakin ingin keluar?')">Logout</a></li>
    </ul>
</div>