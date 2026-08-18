<?php
require_once 'koneksi.php';
$id = $_GET['id'] ?? null;
if ($id && is_numeric($id)) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?status=sukses_hapus");
        exit;
    }   
}
header("Location: index.php?status=gagal_hapus");
exit;
?>