<?php
declare(strict_types=1);
require_once 'koneksi.php';

$bulan = filter_input(INPUT_GET, 'bulan', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 12]
]) ?: null;

$tahun = filter_input(INPUT_GET, 'tahun', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 2000, 'max_range' => 2099]
]) ?: null;

$querySql = "SELECT id, tanggal, nama_transaksi, jenis, nominal FROM transaksi WHERE 1=1";
$params = [];
$types  = "";

if ($bulan !== null) {
    $querySql .= " AND MONTH(tanggal) = ?";
    $params[] = $bulan;
    $types    .= "i";
}

if ($tahun !== null) {
    $querySql .= " AND YEAR(tanggal) = ?";
    $params[] = $tahun;
    $types    .= "i";
}

$querySql .= " ORDER BY tanggal DESC, id DESC";

$stmt = mysqli_prepare($koneksi, $querySql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$daftarTransaksi = mysqli_stmt_get_result($stmt);

$agregatSql = "SELECT 
    COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END), 0) AS total_masuk,
    COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END), 0) AS total_keluar
FROM transaksi WHERE 1=1";

$agregatParams = [];
$agregatTypes  = "";

if ($bulan !== null) {
    $agregatSql .= " AND MONTH(tanggal) = ?";
    $agregatParams[] = $bulan;
    $agregatTypes    .= "i";
}

if ($tahun !== null) {
    $agregatSql .= " AND YEAR(tanggal) = ?";
    $agregatParams[] = $tahun;
    $agregatTypes    .= "i";
}

$stmtAgregat = mysqli_prepare($koneksi, $agregatSql);
if (!empty($agregatParams)) {
    mysqli_stmt_bind_param($stmtAgregat, $agregatTypes, ...$agregatParams);
}
mysqli_stmt_execute($stmtAgregat);
$agregat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtAgregat));

$totalMasuk  = (float) $agregat['total_masuk'];
$totalKeluar = (float) $agregat['total_keluar'];
$saldoBersih = $totalMasuk - $totalKeluar;

$daftarNamaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mini Cashflow Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            margin: 0 auto;
            background-color: #ffffff;
        }
        th, td {
            border: 1px solid #aaaaaa;
            padding: 10px;
        }
        th {
            background-color: #dddddd;
        }
        .bg-masuk {
            background-color: #ccffcc;
        }
        .bg-keluar {
            background-color: #ffcccc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        h2 {
            margin-top: 0;
        }
    </style>
</head>
<body>

<table width="90%">
    <!-- Bagian 1: Ringkasan Saldo -->
    <tr>
        <td colspan="5" class="text-center">
            <h2>Mini Cashflow Dashboard</h2>
            <p>
                <b>Total Masuk:</b> Rp <?= number_format($totalMasuk, 0, ',', '.') ?> &nbsp;|&nbsp;
                <b>Total Keluar:</b> Rp <?= number_format($totalKeluar, 0, ',', '.') ?> &nbsp;|&nbsp;
                <b>Saldo Akhir:</b> Rp <?= number_format($saldoBersih, 0, ',', '.') ?>
            </p>
        </td>
    </tr>

    <!-- Bagian 2: Filter Data -->
    <tr>
        <td colspan="5" style="background-color: #f9f9f9;">
            <form method="GET" style="margin: 0;">
                <b>Filter Transaksi:</b>
                <select name="bulan">
                    <option value="">Semua Bulan</option>
                    <?php foreach ($daftarNamaBulan as $idx => $namaBln): ?>
                        <option value="<?= $idx ?>" <?= ($bulan === $idx) ? 'selected' : '' ?>><?= $namaBln ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="tahun" placeholder="Tahun (YYYY)" value="<?= htmlspecialchars((string)($tahun ?? '')) ?>">
                <button type="submit">Terapkan Filter</button>
                <?php if ($bulan !== null || $tahun !== null): ?>
                    <a href="index.php">Reset</a>
                <?php endif; ?>
            </form>
        </td>
    </tr>

    <!-- Header Tabel Data -->
    <tr>
        <th>TANGGAL</th>
        <th>NAMA TRANSAKSI</th>
        <th>TIPE</th>
        <th>NOMINAL</th>
        <th>AKSI</th>
    </tr>

    <!-- Bagian 3: Form Input (Baris Pertama Tabel Data) -->
    <tr>
        <form action="tambah.php" method="POST">
            <td>
                <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" style="width: 95%;">
            </td>
            <td>
                <input type="text" name="nama_transaksi" placeholder="Masukkan nama transaksi..." required style="width: 95%;">
            </td>
            <td>
                <select name="jenis" required style="width: 95%;">
                    <option value="masuk">Masuk</option>
                    <option value="keluar">Keluar</option>
                </select>
            </td>
            <td>
                <input type="number" name="nominal" min="1" placeholder="Nominal Rp" required style="width: 95%;">
            </td>
            <td class="text-center">
                <button type="submit">Simpan</button>
            </td>
        </form>
    </tr>

    <!-- Bagian 4: Menampilkan Riwayat Transaksi -->
    <?php if (mysqli_num_rows($daftarTransaksi) === 0): ?>
        <tr>
            <td colspan="5" class="text-center">Tidak ada data transaksi yang sesuai filter.</td>
        </tr>
    <?php else: ?>
        <?php while ($row = mysqli_fetch_assoc($daftarTransaksi)): ?>
            <tr>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= htmlspecialchars($row['nama_transaksi']) ?></td>
                <td class="text-center <?= $row['jenis'] === 'masuk' ? 'bg-masuk' : 'bg-keluar' ?>"><?= ucfirst($row['jenis']) ?></td>
                <td class="text-right">Rp <?= number_format((float)$row['nominal'], 0, ',', '.') ?></td>
                <td class="text-center">
                    <button type="button" onclick="konfirmasiHapus(<?= (int)$row['id'] ?>)">Hapus</button>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>

<script>
    function konfirmasiHapus(id) {
        if (confirm('Konfirmasi: Hapus data transaksi ini secara permanen?')) {
            window.location.href = 'hapus.php?id=' + id;
        }
    }
</script>

</body>
</html>