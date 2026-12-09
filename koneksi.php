<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_uts_2");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Samakan nama variabel koneksi agar bisa dipanggil pakai $conn maupun $koneksi
$conn = $koneksi;
?>