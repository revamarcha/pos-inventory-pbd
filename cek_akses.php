<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}

$role_nama = strtolower(trim($_SESSION['nama_role'] ?? ''));
$halaman   = basename($_SERVER['PHP_SELF']);

// Cek apakah user memiliki role Super Admin
$is_super_admin = (strpos($role_nama, 'super') !== false);

if (!$is_super_admin) {
    // Halaman dasar yang boleh diakses semua user yang login
    $halaman_diizinkan = ['dashboard.php', 'kartu_stok.php', 'logout.php'];

    if (strpos($role_nama, 'kasir') !== false) {
        $halaman_diizinkan[] = 'penjualan.php';
    } elseif (strpos($role_nama, 'admin') !== false || strpos($role_nama, 'gudang') !== false) {
        $halaman_diizinkan[] = 'pengadaan.php';
        $halaman_diizinkan[] = 'detail_pengadaan.php';
        $halaman_diizinkan[] = 'penerimaan.php';
    }

    if (!in_array($halaman, $halaman_diizinkan)) {
        echo "<script>
                alert('Akses Ditolak! Role Anda (" . htmlspecialchars($_SESSION['nama_role'] ?? 'User') . ") tidak memiliki izin membuka halaman ini.');
                window.location='dashboard.php';
              </script>";
        exit;
    }
}
?>