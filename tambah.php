<?php
require_once 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal    = trim($_POST['tanggal'] ?? '');
    $nama_transaksi = trim($_POST['nama_transaksi'] ?? '');
    $jenis      = trim($_POST['jenis'] ?? '');
    $nominal    = trim($_POST['nominal'] ?? '');
    if (empty($tanggal) || empty($nama_transaksi) || empty($jenis) || empty($nominal)) {
        die("Error: Semua field wajib diisi!");
    }
    if (!in_array($jenis, ['masuk', 'keluar'])) {
        die("Error: Jenis transaksi tidak valid!");
    }
    if (!is_numeric($nominal) || $nominal <= 0) {
        die("Error: Nominal harus berupa angka lebih dari 0!");
    }
    $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (tanggal, nama_transaksi, jenis, nominal) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssd", $tanggal, $nama_transaksi, $jenis, $nominal);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?status=sukses_tambah");
        exit;
    } else {
        die("Gagal menyimpan data: " . mysqli_error($koneksi));
    }
}
?>